<?php

namespace App\Http\Controllers;

use App\Models\ProductStage;
use App\Models\StageMaterial;
use App\Models\WarehouseProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductStageController extends Controller
{
    /**
     * Get all target products and all their stages for multi-pipeline board
     */
    public function index(Request $request)
    {
        // 1. Get all products that can have stages (finished products / boards only)
        $products = WarehouseProduct::where('type', 'finished')
            ->orderBy('name')
            ->get();

        // 2. Get all stages of these products grouped by product_id
        $allStages = ProductStage::orderBy('order_index')
            ->orderBy('id')
            ->get()
            ->groupBy('product_id');

        $productsData = $products->map(function ($p) use ($allStages) {
            $stagesForProduct = $allStages->get($p->id) ?: collect();
            return [
                'id' => $p->id,
                'name' => $p->name,
                'code' => $p->code,
                'type' => $p->type,
                'quantity' => (float)$p->quantity,
                'stages' => $stagesForProduct->map(function ($s) {
                    return [
                        'id' => $s->id,
                        'product_id' => $s->product_id,
                        'stage_name' => $s->stage_name,
                        'quantity' => (int)$s->quantity,
                        'color' => $s->color,
                        'note' => $s->note,
                        'order_index' => (int)$s->order_index,
                        'assigned_staff' => $s->assigned_staff,
                        'updated_at' => $s->updated_at->toISOString(),
                        'updated_at_human' => $s->updated_at->diffForHumans(),
                    ];
                })->values()->toArray(),
            ];
        });

        return response()->json([
            'products' => $productsData,
        ]);
    }

    /**
     * Store a new stage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tenant.warehouse_products,id',
            'stage_name' => 'required|string|max:255',
            'quantity' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:50',
            'note' => 'nullable|string',
            'assigned_staff' => 'nullable|string|max:255',
        ]);

        $productId = $validated['product_id'];

        // Get max order index
        $maxOrder = ProductStage::where('product_id', $productId)->max('order_index') ?? 0;

        $stage = ProductStage::create([
            'product_id' => $productId,
            'stage_name' => $validated['stage_name'],
            'quantity' => $validated['quantity'] ?? 0,
            'color' => $validated['color'] ?? 'blue',
            'note' => $validated['note'] ?? null,
            'assigned_staff' => $validated['assigned_staff'] ?? null,
            'order_index' => $maxOrder + 1,
        ]);

        return response()->json([
            'message' => 'Tạo công đoạn thành công!',
            'stage' => $stage->load('materials')
        ]);
    }

    /**
     * Update a stage
     */
    public function update(Request $request, $id)
    {
        $stage = ProductStage::findOrFail($id);

        $validated = $request->validate([
            'stage_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'color' => 'required|string|max:50',
            'note' => 'nullable|string',
            'assigned_staff' => 'nullable|string|max:255',
        ]);

        $stage->update($validated);

        return response()->json([
            'message' => 'Cập nhật công đoạn thành công!',
            'stage' => $stage->load('materials')
        ]);
    }

    /**
     * Delete a stage
     */
    public function destroy($id)
    {
        $stage = ProductStage::findOrFail($id);
        $stage->delete();

        return response()->json([
            'message' => 'Xóa công đoạn thành công!'
        ]);
    }

    /**
     * Reorder stages (Drag and drop sorting)
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'stage_ids' => 'required|array',
            'stage_ids.*' => 'required|exists:tenant.product_stages,id',
        ]);

        DB::connection('tenant')->transaction(function () use ($validated) {
            foreach ($validated['stage_ids'] as $idx => $id) {
                ProductStage::where('id', $id)->update(['order_index' => $idx]);
            }
        });

        return response()->json([
            'message' => 'Sắp xếp thứ tự công đoạn thành công!'
        ]);
    }

    /**
     * Add material requirement to a stage
     */
    public function addMaterial(Request $request, $stageId)
    {
        $stage = ProductStage::findOrFail($stageId);

        $validated = $request->validate([
            'material_name' => 'required|string|max:255',
            'quantity_needed' => 'required|numeric|min:0.001',
        ]);

        $material = StageMaterial::create([
            'stage_id' => $stage->id,
            'material_name' => $validated['material_name'],
            'quantity_needed' => $validated['quantity_needed'],
        ]);

        return response()->json([
            'message' => 'Thêm linh kiện định mức thành công!',
            'material' => $material
        ]);
    }

    /**
     * Delete material from a stage
     */
    public function deleteMaterial($id)
    {
        $material = StageMaterial::findOrFail($id);
        $material->delete();

        return response()->json([
            'message' => 'Xóa linh kiện định mức thành công!'
        ]);
    }
}
