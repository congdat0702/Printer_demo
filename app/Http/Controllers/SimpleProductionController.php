<?php

namespace App\Http\Controllers;

use App\Models\WarehouseProduct;
use App\Models\WarehouseProductBom;
use App\Models\SimpleProductionOrder;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SimpleProductionController extends Controller
{
    /**
     * Get all products of type semi_finished or finished along with their BOM config
     */
    public function getBoms(Request $request)
    {
        $products = WarehouseProduct::whereIn('type', ['semi_finished', 'finished'])
            ->with(['bomComponents'])
            ->orderBy('type', 'desc')
            ->orderBy('name')
            ->get();

        return response()->json($products);
    }

    /**
     * Save/Update BOM formula for a product
     */
    public function saveBom(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tenant.warehouse_products,id',
            'components' => 'present|array',
            'components.*.component_id' => 'required|exists:tenant.warehouse_products,id',
            'components.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        $productId = $validated['product_id'];
        $components = $validated['components'];

        // Circular Dependency Check
        foreach ($components as $comp) {
            if ($comp['component_id'] == $productId) {
                return response()->json([
                    'message' => 'Sản phẩm không thể chứa chính nó trong định mức BOM!'
                ], 422);
            }
            
            if ($this->hasCircularDependency($productId, $comp['component_id'])) {
                return response()->json([
                    'message' => 'Lỗi vòng lặp BOM: Linh kiện được chọn dẫn tới mối quan hệ tuần hoàn!'
                ], 422);
            }
        }

        DB::connection('tenant')->transaction(function () use ($productId, $components) {
            // Delete old BOM items
            WarehouseProductBom::where('product_id', $productId)->delete();

            // Insert new BOM items
            foreach ($components as $comp) {
                WarehouseProductBom::create([
                    'product_id' => $productId,
                    'component_id' => $comp['component_id'],
                    'quantity' => $comp['quantity']
                ]);
            }
        });

        return response()->json([
            'message' => 'Đã lưu công thức BOM thành công!'
        ]);
    }

    /**
     * Circular Dependency Check using DFS
     */
    private function hasCircularDependency($rootProductId, $currentComponentId)
    {
        if ($rootProductId == $currentComponentId) {
            return true;
        }

        $childBoms = WarehouseProductBom::where('product_id', $currentComponentId)->get();
        foreach ($childBoms as $bom) {
            if ($this->hasCircularDependency($rootProductId, $bom->component_id)) {
                return true;
            }
        }

        return false;
    }

    /**
     * List all simple production orders
     */
    public function getProductionOrders(Request $request)
    {
        $orders = SimpleProductionOrder::with(['product'])
            ->orderBy('id', 'desc')
            ->get();

        // Dynamically compute the current inventory & shortage status for each order
        $orders->each(function ($order) {
            $order->bom_details = $this->calculateExplodedShortage($order->product_id, $order->quantity);
        });

        return response()->json($orders);
    }

    /**
     * Create a new simple production order
     */
    public function storeProductionOrder(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tenant.warehouse_products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Auto generate code like LSX001, LSX002
        $count = SimpleProductionOrder::count();
        $code = 'LSX' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        $order = SimpleProductionOrder::create([
            'code' => $code,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'status' => 'pending',
        ]);

        $order->load('product');
        $order->bom_details = $this->calculateExplodedShortage($order->product_id, $order->quantity);

        return response()->json([
            'message' => 'Đã tạo lệnh sản xuất thành công!',
            'order' => $order
        ], 201);
    }

    /**
     * Start/execute production (deduct stock, increment target)
     */
    public function executeProductionOrder(Request $request, $id)
    {
        $order = SimpleProductionOrder::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Lệnh sản xuất này đã được thực hiện hoặc đã hủy!'
            ], 422);
        }

        $bomDetails = $this->calculateExplodedShortage($order->product_id, $order->quantity);

        // Check if there is any shortage
        if ($bomDetails['has_shortage']) {
            return response()->json([
                'message' => 'Không thể sản xuất vì còn linh kiện bị thiếu!'
            ], 422);
        }

        DB::connection('tenant')->transaction(function () use ($order, $bomDetails) {
            // 1. Deduct ingredients
            foreach ($bomDetails['requirements'] as $req) {
                $comp = WarehouseProduct::findOrFail($req['product_id']);
                $comp->decrement('quantity', $req['needed_qty']);

                // Record Stock movement OUT
                StockMovement::create([
                    'product_id' => $comp->id,
                    'type' => 'OUT',
                    'quantity' => $req['needed_qty'],
                    'reference_type' => 'production_order',
                    'reference_id' => $order->id,
                    'notes' => "Tiêu hao sản xuất cho lệnh: {$order->code}"
                ]);
            }

            // 2. Increment final product
            $targetProduct = WarehouseProduct::findOrFail($order->product_id);
            $targetProduct->increment('quantity', $order->quantity);

            // Record Stock movement IN
            StockMovement::create([
                'product_id' => $targetProduct->id,
                'type' => 'IN',
                'quantity' => $order->quantity,
                'reference_type' => 'production_order',
                'reference_id' => $order->id,
                'notes' => "Nhập kho thành phẩm từ lệnh: {$order->code}"
            ]);

            // 3. Mark completed and store snapshot
            $order->update([
                'status' => 'completed',
                'bom_snapshot' => $bomDetails
            ]);
        });

        return response()->json([
            'message' => 'Đã sản xuất thành công! Kho hàng đã được cập nhật.',
            'order' => $order->load('product')
        ]);
    }

    /**
     * Cancel a production order
     */
    public function cancelProductionOrder(Request $request, $id)
    {
        $order = SimpleProductionOrder::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Chỉ có thể hủy lệnh sản xuất đang chờ!'
            ], 422);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Đã hủy lệnh sản xuất!',
            'order' => $order->load('product')
        ]);
    }

    /**
     * Calculate exploded BOM and check shortages
     */
    private function calculateExplodedShortage($productId, $quantity)
    {
        $requirements = [];
        $this->explodeLeafIngredients($productId, $quantity, $requirements);

        $hasShortage = false;
        $requirementsData = [];

        foreach ($requirements as $pId => $neededQty) {
            $p = WarehouseProduct::find($pId);
            $stock = $p ? $p->quantity : 0.0;
            $shortage = max(0, $neededQty - $stock);
            if ($shortage > 0) {
                $hasShortage = true;
            }

            $requirementsData[] = [
                'product_id' => $pId,
                'name' => $p ? $p->name : 'N/A',
                'code' => $p ? $p->code : 'N/A',
                'type' => $p ? $p->type : 'material',
                'needed_qty' => $neededQty,
                'stock' => $stock,
                'shortage' => $shortage,
                'status' => $shortage == 0
            ];
        }

        return [
            'requirements' => $requirementsData,
            'has_shortage' => $hasShortage
        ];
    }

    /**
     * Recursive DFS helper to find and aggregate bottom leaf ingredients
     */
    private function explodeLeafIngredients($productId, $quantity, &$requirements)
    {
        $bomItems = WarehouseProductBom::where('product_id', $productId)->get();

        if ($bomItems->isEmpty()) {
            // It's a leaf item (raw material)
            $requirements[$productId] = ($requirements[$productId] ?? 0.0) + $quantity;
            return;
        }

        foreach ($bomItems as $item) {
            $needed = $item->quantity * $quantity;
            $this->explodeLeafIngredients($item->component_id, $needed, $requirements);
        }
    }

    /**
     * Calculate batch material requirements for multiple products
     * POST /warehouse/simple-production/calculate-batch
     */
    public function calculateBatch(Request $request)
    {
        $validated = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:tenant.warehouse_products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        $breakdown   = [];   // Per-product material breakdown
        $totalMap    = [];   // Aggregated across all products: product_id => total_needed

        foreach ($validated['items'] as $item) {
            $product  = WarehouseProduct::find($item['product_id']);
            $qty      = $item['quantity'];
            $perProductReqs = [];

            $this->explodeLeafIngredients($item['product_id'], $qty, $perProductReqs);

            // Build per-product breakdown row
            $materials = [];
            foreach ($perProductReqs as $pId => $needed) {
                $mat = WarehouseProduct::find($pId);
                $materials[] = [
                    'product_id' => $pId,
                    'name'       => $mat ? $mat->name : 'N/A',
                    'code'       => $mat ? $mat->code : 'N/A',
                    'needed'     => $needed,
                ];
                // Aggregate into total map
                $totalMap[$pId] = ($totalMap[$pId] ?? 0.0) + $needed;
            }

            $breakdown[] = [
                'product_id'   => $item['product_id'],
                'product_name' => $product ? $product->name : 'N/A',
                'product_code' => $product ? $product->code : 'N/A',
                'quantity'     => $qty,
                'materials'    => $materials,
                'has_bom'      => !empty($materials),
            ];
        }

        // Build total summary with stock comparison
        $hasShortage = false;
        $total = [];
        foreach ($totalMap as $pId => $totalNeeded) {
            $mat      = WarehouseProduct::find($pId);
            $stock    = $mat ? (float)$mat->quantity : 0.0;
            $shortage = max(0, $totalNeeded - $stock);
            if ($shortage > 0) $hasShortage = true;

            $total[] = [
                'product_id'   => $pId,
                'name'         => $mat ? $mat->name : 'N/A',
                'code'         => $mat ? $mat->code : 'N/A',
                'total_needed' => $totalNeeded,
                'stock'        => $stock,
                'shortage'     => $shortage,
                'status'       => $shortage == 0,
            ];
        }

        // Sort total by name
        usort($total, fn($a, $b) => strcmp($a['name'], $b['name']));

        return response()->json([
            'breakdown'   => $breakdown,
            'total'       => $total,
            'has_shortage' => $hasShortage,
        ]);
    }

    /**
     * Execute batch production: deduct materials, add finished products, record movements
     * POST /warehouse/simple-production/execute-batch
     */
    public function executeBatch(Request $request)
    {
        $validated = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:tenant.warehouse_products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        // First verify no shortages across all items
        $totalMap = [];
        foreach ($validated['items'] as $item) {
            $reqs = [];
            $this->explodeLeafIngredients($item['product_id'], $item['quantity'], $reqs);
            foreach ($reqs as $pId => $needed) {
                $totalMap[$pId] = ($totalMap[$pId] ?? 0.0) + $needed;
            }
        }

        foreach ($totalMap as $pId => $totalNeeded) {
            $mat = WarehouseProduct::find($pId);
            $stock = $mat ? (float)$mat->quantity : 0.0;
            if ($totalNeeded > $stock) {
                return response()->json([
                    'message' => 'Không thể sản xuất — còn nguyên liệu bị thiếu!'
                ], 422);
            }
        }

        // Generate a batch code
        $count = SimpleProductionOrder::count();
        $batchCode = 'BATCH' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        DB::connection('tenant')->transaction(function () use ($validated, $totalMap, $batchCode, $count) {
            // 1. Deduct all raw materials once
            foreach ($totalMap as $pId => $totalNeeded) {
                $mat = WarehouseProduct::findOrFail($pId);
                $mat->decrement('quantity', $totalNeeded);

                StockMovement::create([
                    'product_id'     => $pId,
                    'type'           => 'OUT',
                    'quantity'       => $totalNeeded,
                    'reference_type' => 'production_order',
                    'reference_id'   => $count + 1,
                    'notes'          => "Tiêu hao sản xuất lô lệnh: {$batchCode}",
                ]);
            }

            // 2. Add finished/semi-finished products & create order records
            foreach ($validated['items'] as $item) {
                $target = WarehouseProduct::findOrFail($item['product_id']);
                $target->increment('quantity', $item['quantity']);

                $orderCode = $batchCode . '-' . $target->code;
                $order = SimpleProductionOrder::create([
                    'code'       => $orderCode,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'status'     => 'completed',
                ]);

                StockMovement::create([
                    'product_id'     => $item['product_id'],
                    'type'           => 'IN',
                    'quantity'       => $item['quantity'],
                    'reference_type' => 'production_order',
                    'reference_id'   => $order->id,
                    'notes'          => "Nhập kho từ lô sản xuất: {$batchCode}",
                ]);
            }
        });

        return response()->json([
            'message'    => "Lô sản xuất {$batchCode} hoàn thành! Kho đã được cập nhật.",
            'batch_code' => $batchCode,
        ]);
    }
}
