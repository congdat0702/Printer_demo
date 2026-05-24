<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use App\Models\ProductionOrderStep;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowStep;
use App\Models\StepOutput;
use App\Models\QcRecord;
use App\Models\BomItem;
use App\Models\WarehouseProductBom;
use App\Models\WarehouseProduct;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductionOrderController extends Controller
{
    /**
     * List all production orders
     */
    public function index()
    {
        $orders = ProductionOrder::with([
            'workflow.product',
            'steps.workflowStep.outputs.product',
            'steps.workflowStep.bomItems.component',
            'steps.qcRecords'
        ])->orderBy('created_at', 'desc')->get();

        return response()->json($orders);
    }

    /**
     * Show details of a production order
     */
    public function show($id)
    {
        $order = ProductionOrder::with([
            'workflow.product',
            'steps.workflowStep.outputs.product',
            'steps.workflowStep.bomItems.component',
            'steps.qcRecords'
        ])->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Create a new production order and seed steps
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'workflow_template_id' => 'required|exists:tenant.workflow_templates,id',
            'target_quantity'      => 'required|integer|min:1',
            'scheduled_start'      => 'nullable|date',
            'serial_no'            => 'nullable|string',
        ]);

        $template = WorkflowTemplate::with('steps')->findOrFail($validated['workflow_template_id']);

        if ($template->steps->isEmpty()) {
            return response()->json([
                'message' => 'Quy trình này chưa cấu hình các công đoạn!'
            ], 422);
        }

        // Generate batch_no (LOT-YYYYMMDD-NNN)
        $today = date('Ymd');
        $countToday = ProductionOrder::where('batch_no', 'like', "LOT-{$today}-%")->count();
        $nextSeq = $countToday + 1;
        $batchNo = 'LOT-' . $today . '-' . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $order = DB::connection('tenant')->transaction(function () use ($validated, $batchNo, $template) {
            $order = ProductionOrder::create([
                'workflow_template_id' => $validated['workflow_template_id'],
                'target_quantity'      => $validated['target_quantity'],
                'status'               => 'planned',
                'batch_no'             => $batchNo,
                'serial_no'            => $validated['serial_no'] ?? null,
                'scheduled_start'      => $validated['scheduled_start'] ?? null,
            ]);

            foreach ($template->steps->sortBy('step_order') as $step) {
                ProductionOrderStep::create([
                    'production_order_id' => $order->id,
                    'workflow_step_id'    => $step->id,
                    'status'              => 'pending',
                    'actual_quantity'     => 0,
                ]);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Lệnh sản xuất đã được tạo thành công!',
            'order'   => $order->load([
                'workflow.product',
                'steps.workflowStep.outputs.product',
                'steps.workflowStep.bomItems.component',
                'steps.qcRecords'
            ])
        ]);
    }

    /**
     * Start a specific production step
     */
    public function startStep(Request $request, $orderId, $stepId)
    {
        $order = ProductionOrder::findOrFail($orderId);
        $step = ProductionOrderStep::where('production_order_id', $orderId)
            ->where('id', $stepId)
            ->firstOrFail();

        if ($step->status !== 'pending') {
            return response()->json(['message' => 'Chỉ có thể bắt đầu công đoạn đang ở trạng thái Chờ (pending)!'], 422);
        }

        DB::connection('tenant')->transaction(function () use ($order, $step) {
            $now = Carbon::now();

            // If order is still planned, mark it as in_progress and perform BOM consumption
            if ($order->status === 'planned') {
                $order->update([
                    'status'       => 'in_progress',
                    'actual_start' => $now
                ]);

                // Consume global BOM components (not assigned to specific steps)
                $this->consumeBomComponents($order, null, true);
            }

            // Consume BOM components specific to this workflow step
            $this->consumeBomComponents($order, $step->workflow_step_id, false);

            $step->update([
                'status'     => 'in_progress',
                'started_at' => $now
            ]);
        });

        return response()->json([
            'message' => 'Đã bắt đầu công đoạn thành công!',
            'order'   => $order->load([
                'workflow.product',
                'steps.workflowStep.outputs.product',
                'steps.workflowStep.bomItems.component',
                'steps.qcRecords'
            ])
        ]);
    }

    /**
     * Ghi nhận kết quả 1 buổi làm (không đóng công đoạn)
     * session_type: 'production' (mặc định) | 'rework' (buổi sửa lỗi)
     */
    public function recordPartialStep(Request $request, $orderId, $stepId)
    {
        $validated = $request->validate([
            'done_qty'      => 'required|integer|min:1',
            'passed_qty'    => 'required|integer|min:0',
            'failed_qty'    => 'required|integer|min:0',
            'session_label' => 'nullable|string|max:100',
            'session_type'  => 'nullable|in:production,rework',
            'notes'         => 'nullable|string',
        ]);

        $step = ProductionOrderStep::where('production_order_id', $orderId)
            ->where('id', $stepId)
            ->firstOrFail();

        if ($step->status !== 'in_progress') {
            return response()->json(['message' => 'Chỉ có thể ghi nhận kết quả khi công đoạn đang thực hiện!'], 422);
        }

        if ($validated['passed_qty'] + $validated['failed_qty'] > $validated['done_qty']) {
            return response()->json(['message' => 'Số đạt + số lỗi không được vượt quá số lượng đã làm trong buổi này!'], 422);
        }

        $sessionType = $validated['session_type'] ?? 'production';

        // Với buổi sửa lỗi, kiểm tra không vượt quá số lỗi còn lại có thể sửa
        if ($sessionType === 'rework') {
            $totalProdFailed = QcRecord::where('production_order_step_id', $step->id)
                ->where('session_type', 'production')->sum('failed_qty');
            $totalReworked = QcRecord::where('production_order_step_id', $step->id)
                ->where('session_type', 'rework')->sum('done_qty');
            $availableToRework = max(0, $totalProdFailed - $totalReworked);

            if ($validated['done_qty'] > $availableToRework) {
                return response()->json([
                    'message' => "Chỉ có {$availableToRework} cái lỗi có thể đưa vào sửa. Vui lòng kiểm tra lại!"
                ], 422);
            }
        }

        DB::connection('tenant')->transaction(function () use ($step, $validated, $sessionType) {
            QcRecord::create([
                'production_order_step_id' => $step->id,
                'done_qty'      => $validated['done_qty'],
                'passed_qty'    => $validated['passed_qty'],
                'failed_qty'    => $validated['failed_qty'],
                'notes'         => $validated['notes'] ?? null,
                'session_label' => $validated['session_label'] ?? null,
                'session_type'  => $sessionType,
            ]);

            // actual_quantity = tổng sản xuất (không tính sửa lỗi)
            $totalDone = QcRecord::where('production_order_step_id', $step->id)
                ->where('session_type', 'production')
                ->sum('done_qty');
            $step->update(['actual_quantity' => $totalDone]);
        });

        $step->load(['workflowStep.outputs.product', 'qcRecords']);

        return response()->json([
            'message' => $sessionType === 'rework' ? 'Đã ghi nhận kết quả sửa lỗi!' : 'Đã ghi nhận kết quả buổi làm!',
            'step'    => $step,
        ]);
    }

    /**
     * Complete a specific production step with QC check & inventory updates
     */
    public function completeStep(Request $request, $orderId, $stepId)
    {
        $validated = $request->validate([
            'passed_qty'    => 'nullable|integer|min:0',
            'failed_qty'    => 'nullable|integer|min:0',
            'done_qty'      => 'nullable|integer|min:0',
            'session_label' => 'nullable|string|max:100',
            'notes'         => 'nullable|string',
        ]);

        $order = ProductionOrder::with('workflow')->findOrFail($orderId);
        $step = ProductionOrderStep::with('workflowStep.outputs', 'qcRecords')
            ->where('production_order_id', $orderId)
            ->where('id', $stepId)
            ->firstOrFail();

        if ($step->status !== 'in_progress') {
            return response()->json(['message' => 'Chỉ có thể hoàn thành công đoạn đang thực hiện (in_progress)!'], 422);
        }

        DB::connection('tenant')->transaction(function () use ($order, $step, $validated) {
            $now = Carbon::now();

            // --- Tính tổng từ tất cả buổi sản xuất đã ghi ---
            $prodRecords   = $step->qcRecords->where('session_type', 'production');
            $reworkRecords = $step->qcRecords->where('session_type', 'rework');

            $existingProdPassed = $prodRecords->sum('passed_qty');
            $existingProdFailed = $prodRecords->sum('failed_qty');
            $existingProdDone   = $prodRecords->sum('done_qty') ?: $prodRecords->count();

            $existingReworkPassed = $reworkRecords->sum('passed_qty');
            $existingReworkFailed = $reworkRecords->sum('failed_qty'); // vẫn lỗi sau sửa

            // Nếu có giá trị nhập thêm ở buổi cuối (sản xuất), thêm 1 record nữa
            $finalDone   = $validated['done_qty']   ?? 0;
            $finalPassed = $validated['passed_qty'] ?? 0;
            $finalFailed = $validated['failed_qty'] ?? 0;

            if ($finalDone > 0 || $finalPassed > 0 || $finalFailed > 0) {
                QcRecord::create([
                    'production_order_step_id' => $step->id,
                    'done_qty'      => $finalDone ?: ($finalPassed + $finalFailed),
                    'passed_qty'    => $finalPassed,
                    'failed_qty'    => $finalFailed,
                    'notes'         => $validated['notes'] ?? null,
                    'session_label' => $validated['session_label'] ?? 'Buổi nghiệm thu cuối',
                    'session_type'  => 'production',
                ]);
            }

            // Tổng hợp chính xác:
            // totalPassed = sản xuất đạt + sửa lỗi đạt
            // totalFailed = sản xuất lỗi - đã đưa vào sửa + vẫn lỗi sau sửa
            $totalProdPassed = $existingProdPassed + $finalPassed;
            $totalProdFailed = $existingProdFailed + $finalFailed;
            $totalProdDone   = $existingProdDone + ($finalDone ?: ($finalPassed + $finalFailed));

            $totalPassed = $totalProdPassed + $existingReworkPassed;
            $totalFailed = $totalProdFailed - $reworkRecords->sum('done_qty') + $existingReworkFailed;
            $totalFailed = max(0, $totalFailed); // không âm
            $totalDone   = $totalProdDone;

            // 2. Close the step
            $step->update([
                'status'          => 'completed',
                'finished_at'     => $now,
                'actual_quantity' => $totalDone,
            ]);

            // 3. Process step outputs (adjust inventory)
            $hasGoodOutput = false;
            foreach ($step->workflowStep->outputs as $output) {
                if ($output->output_type === 'GOOD' && $totalPassed > 0) {
                    $hasGoodOutput = true;
                    $prodQty = $output->qty * $totalPassed;
                    $product = WarehouseProduct::findOrFail($output->output_product_id);
                    $product->increment('quantity', $prodQty);

                    StockMovement::create([
                        'product_id'     => $product->id,
                        'type'           => 'IN',
                        'quantity'       => $prodQty,
                        'reference_type' => 'production_order',
                        'reference_id'   => $order->id,
                        'notes'          => "Bán thành phẩm từ công đoạn: {$step->workflowStep->name} (Batch: {$order->batch_no})",
                    ]);
                } elseif ($output->output_type === 'SCRAP' && $totalFailed > 0) {
                    $scrapQty = $output->qty * $totalFailed;
                    $product = WarehouseProduct::findOrFail($output->output_product_id);
                    $product->increment('quantity', $scrapQty);

                    StockMovement::create([
                        'product_id'     => $product->id,
                        'type'           => 'SCRAP',
                        'quantity'       => $scrapQty,
                        'reference_type' => 'production_order',
                        'reference_id'   => $order->id,
                        'notes'          => "Hao hụt/Phế phẩm từ công đoạn: {$step->workflowStep->name} (Batch: {$order->batch_no})",
                    ]);
                }
            }

            if ($totalFailed > 0 && !$step->workflowStep->outputs->contains('output_type', 'SCRAP')) {
                StockMovement::create([
                    'product_id'     => $order->workflow->product_id,
                    'type'           => 'SCRAP',
                    'quantity'       => $totalFailed,
                    'reference_type' => 'production_order',
                    'reference_id'   => $order->id,
                    'notes'          => "Lỗi hỏng công đoạn: {$step->workflowStep->name} (Batch: {$order->batch_no})",
                ]);
            }

            // 4. Check if this is the final step
            $remainingSteps = ProductionOrderStep::where('production_order_id', $order->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->count();

            if ($remainingSteps === 0) {
                $order->update([
                    'status'       => 'completed',
                    'completed_at' => $now
                ]);

                if (!$hasGoodOutput) {
                    $finalProduct = WarehouseProduct::findOrFail($order->workflow->product_id);
                    $finalProduct->increment('quantity', $totalPassed);

                    StockMovement::create([
                        'product_id'     => $finalProduct->id,
                        'type'           => 'IN',
                        'quantity'       => $totalPassed,
                        'reference_type' => 'production_order',
                        'reference_id'   => $order->id,
                        'notes'          => "Thành phẩm hoàn thành từ Lệnh sản xuất (Batch: {$order->batch_no})",
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Đã hoàn thành công đoạn và cập nhật kho hàng!',
            'order'   => $order->load([
                'workflow.product',
                'steps.workflowStep.outputs.product',
                'steps.workflowStep.bomItems.component',
                'steps.qcRecords'
            ])
        ]);
    }


    /**
     * Consume BOM components and record stock movements
     */
    private function consumeBomComponents(ProductionOrder $order, $workflowStepId = null, $isGlobal = false)
    {
        $productId = $order->workflow->product_id;
        $targetQty = $order->target_quantity;

        // Fetch BOM components using the new bom_items table
        $query = BomItem::where('product_id', $productId);
        if ($isGlobal) {
            $query->whereNull('workflow_step_id');
        } else {
            $query->where('workflow_step_id', $workflowStepId);
        }
        $bomItems = $query->get();

        // Fallback to legacy warehouse_product_boms table if new one is empty and we are looking for global components
        if ($bomItems->isEmpty()) {
            $legacyQuery = WarehouseProductBom::where('product_id', $productId);
            if ($isGlobal) {
                $legacyQuery->whereNull('workflow_step_id');
            } else {
                $legacyQuery->where('workflow_step_id', $workflowStepId);
            }
            $bomItems = $legacyQuery->get()->map(function ($item) {
                return (object)[
                    'component_id' => $item->component_id,
                    'qty'          => $item->quantity
                ];
            });
        }

        foreach ($bomItems as $item) {
            $neededQty = $item->qty * $targetQty;
            $component = WarehouseProduct::findOrFail($item->component_id);

            // Decrement inventory
            $component->decrement('quantity', $neededQty);

            // Fetch step name for notes if available
            $stepName = '';
            if (!$isGlobal && $workflowStepId) {
                $ws = WorkflowStep::find($workflowStepId);
                if ($ws) {
                    $stepName = " cho công đoạn: {$ws->name}";
                }
            }

            // Record stock movement (OUT)
            StockMovement::create([
                'product_id'     => $component->id,
                'type'           => 'OUT',
                'quantity'       => $neededQty,
                'reference_type' => 'production_order',
                'reference_id'   => $order->id,
                'notes'          => "Tiêu hao nguyên vật liệu{$stepName} cho Lệnh sản xuất: {$order->batch_no}",
            ]);
        }
    }

    /**
     * Tính toán thiếu hụt vật tư & Tồn WIP bằng thuật toán lan truyền ngược trên DAG
     */
    public function calculateShortage(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tenant.warehouse_products,id',
            'quantity'   => 'required|numeric|min:0.0001',
        ]);

        $productId = $validated['product_id'];
        $qtyRequired = (float)$validated['quantity'];

        // Load all warehouse products to initialize the stock pool
        $products = WarehouseProduct::all();
        $inventoryPool = [];
        $productNames = [];
        $productTypes = [];
        foreach ($products as $p) {
            $inventoryPool[$p->id] = (float)$p->quantity;
            $productNames[$p->id] = $p->name;
            $productTypes[$p->id] = $p->type; // 'material', 'semi_finished', 'finished'
        }

        $wipUsed = [];
        $rawShortages = [];
        $processesToRun = [];

        // Recursive solver definition
        $resolve = function ($prodId, $reqQty) use (&$resolve, &$inventoryPool, &$wipUsed, &$rawShortages, &$processesToRun, $productNames, $productTypes) {
            $availableStock = $inventoryPool[$prodId] ?? 0.0;

            if ($availableStock >= $reqQty) {
                // Đủ tồn kho
                $inventoryPool[$prodId] -= $reqQty;
                $wipUsed[$prodId] = ($wipUsed[$prodId] ?? 0.0) + $reqQty;
                return;
            } else {
                // Tiêu thụ hết số lượng có sẵn
                $qtyNeeded = $reqQty - $availableStock;
                if ($availableStock > 0.0) {
                    $wipUsed[$prodId] = ($wipUsed[$prodId] ?? 0.0) + $availableStock;
                    $inventoryPool[$prodId] = 0.0;
                }

                // Tìm công đoạn sản xuất ra sản phẩm này
                $stepOutput = \App\Models\StepOutput::where('output_product_id', $prodId)->first();
                if ($stepOutput) {
                    $step = $stepOutput->step;
                    if ($step) {
                        $outputQtyPerRun = (float)($stepOutput->qty ?: 1.0);
                        $runsNeeded = $qtyNeeded / $outputQtyPerRun;

                        $processesToRun[] = [
                            'step_id' => $step->id,
                            'step_name' => $step->name,
                            'runs' => $runsNeeded,
                            'output_product_id' => $prodId,
                            'output_product_name' => $productNames[$prodId] ?? 'Không rõ',
                            'output_qty' => $qtyNeeded
                        ];

                        // Lấy các BOM items (inputs) của công đoạn này
                        $bomItems = \App\Models\BomItem::where('workflow_step_id', $step->id)->get();
                        if ($bomItems->isEmpty()) {
                            // Fallback to legacy
                            $bomItems = \App\Models\WarehouseProductBom::where('workflow_step_id', $step->id)->get()->map(function($item) {
                                return (object)[
                                    'component_id' => $item->component_id,
                                    'qty' => $item->quantity
                                ];
                            });
                        }

                        foreach ($bomItems as $bomItem) {
                            $inputQtyNeeded = (float)$bomItem->qty * $runsNeeded;
                            $resolve($bomItem->component_id, $inputQtyNeeded);
                        }
                        return;
                    }
                }

                // Không có công đoạn nào sản xuất -> Đây là nguyên vật liệu thô (raw material)
                $rawShortages[$prodId] = ($rawShortages[$prodId] ?? 0.0) + $qtyNeeded;
            }
        };

        // Run the solver
        $resolve($productId, $qtyRequired);

        // Format outputs
        $wipBreakdown = [];
        foreach ($wipUsed as $pId => $qty) {
            if ($qty > 0) {
                $origProd = WarehouseProduct::find($pId);
                $wipBreakdown[] = [
                    'product_id' => $pId,
                    'name' => $productNames[$pId] ?? 'Không rõ',
                    'type' => $productTypes[$pId] ?? 'material',
                    'quantity_used' => $qty,
                    'current_stock' => $origProd ? (float)$origProd->quantity : 0.0
                ];
            }
        }

        $shortageBreakdown = [];
        foreach ($rawShortages as $pId => $missingQty) {
            $p = WarehouseProduct::find($pId);
            $shortageBreakdown[] = [
                'product_id' => $pId,
                'name' => $productNames[$pId] ?? 'Không rõ',
                'type' => $productTypes[$pId] ?? 'material',
                'available' => $p ? (float)$p->quantity : 0.0,
                'missing' => $missingQty,
                'required' => ($p ? (float)$p->quantity : 0.0) + $missingQty,
            ];
        }

        return response()->json([
            'target_product' => $productNames[$productId] ?? '',
            'target_quantity' => $qtyRequired,
            'wip_used' => $wipBreakdown,
            'shortages' => $shortageBreakdown,
            'processes' => $processesToRun
        ]);
    }

    /**
     * Get data for Visual Production Flow Board
     */
    public function getFlowBoardData(Request $request)
    {
        // 1. Get all workflow templates
        $templates = WorkflowTemplate::with(['product'])->get()->map(function ($t) {
            return [
                'id' => $t->id,
                'name' => $t->name,
                'description' => $t->description,
                'product_id' => $t->product_id,
                'product_name' => $t->product ? $t->product->name : '',
                'product_code' => $t->product ? $t->product->code : '',
            ];
        });

        // 2. Determine selected workflow template
        $templateId = $request->input('workflow_template_id');
        if (!$templateId && $templates->isNotEmpty()) {
            $templateId = $templates->first()['id'];
        }

        $selectedTemplate = null;
        $stepsData = [];

        if ($templateId) {
            $template = WorkflowTemplate::with([
                'product',
                'steps' => function ($query) {
                    $query->orderBy('step_order');
                },
                'steps.outputs.product',
                'steps.bomItems.component',
            ])->find($templateId);

            if ($template) {
                $selectedTemplate = [
                    'id' => $template->id,
                    'name' => $template->name,
                    'description' => $template->description,
                    'product_name' => $template->product ? $template->product->name : 'N/A',
                    'product_code' => $template->product ? $template->product->code : 'N/A',
                ];

                foreach ($template->steps as $step) {
                    // Output product details (represent step completion / WIP stock at step)
                    $outputProduct = null;
                    $goodOutput = $step->outputs->where('output_type', 'GOOD')->first();
                    if ($goodOutput && $goodOutput->product) {
                        $outputProduct = [
                            'id' => $goodOutput->product->id,
                            'name' => $goodOutput->product->name,
                            'code' => $goodOutput->product->code,
                            'type' => $goodOutput->product->type,
                            'current_stock' => (float)$goodOutput->product->quantity,
                        ];
                    }

                    // Input components (represent BOM checklist "biết thiếu gì")
                    $inputs = [];
                    foreach ($step->bomItems as $bomItem) {
                        if ($bomItem->component) {
                            $inputs[] = [
                                'product_id' => $bomItem->component->id,
                                'name' => $bomItem->component->name,
                                'code' => $bomItem->component->code,
                                'type' => $bomItem->component->type,
                                'current_stock' => (float)$bomItem->component->quantity,
                                'qty_needed' => (float)$bomItem->qty,
                            ];
                        }
                    }
                    // Fallback to legacy boms if bomItems are empty
                    if (empty($inputs)) {
                        $legacyBoms = WarehouseProductBom::with('component')
                            ->where('product_id', $template->product_id)
                            ->where('workflow_step_id', $step->id)
                            ->get();
                        foreach ($legacyBoms as $bomItem) {
                            if ($bomItem->component) {
                                $inputs[] = [
                                    'product_id' => $bomItem->component->id,
                                    'name' => $bomItem->component->name,
                                    'code' => $bomItem->component->code,
                                    'type' => $bomItem->component->type,
                                    'current_stock' => (float)$bomItem->component->quantity,
                                    'qty_needed' => (float)$bomItem->quantity,
                                ];
                            }
                        }
                    }

                    // Query active production step runs
                    $activeSteps = ProductionOrderStep::where('workflow_step_id', $step->id)
                        ->where('status', 'in_progress')
                        ->with(['qcRecords'])
                        ->get();

                    // Calculate active/WIP quantities
                    $activeCount = $activeSteps->count();
                    $totalPassed = 0;
                    $totalFailed = 0;
                    $totalReworked = 0;

                    // Aggregate order metrics for this step
                    $allStepRuns = ProductionOrderStep::where('workflow_step_id', $step->id)
                        ->whereHas('order', function ($q) {
                            $q->whereIn('status', ['planned', 'in_progress']);
                        })
                        ->with(['qcRecords'])
                        ->get();

                    foreach ($allStepRuns as $run) {
                        $prodRecords = $run->qcRecords->where('session_type', 'production');
                        $reworkRecords = $run->qcRecords->where('session_type', 'rework');

                        $totalPassed += $prodRecords->sum('passed_qty') + $reworkRecords->sum('passed_qty');
                        
                        $failProduction = $prodRecords->sum('failed_qty');
                        $doneRework = $reworkRecords->sum('done_qty');
                        
                        $totalFailed += $failProduction;
                        $totalReworked += $doneRework;
                    }

                    // Active WIP quantity (total target quantity of in_progress steps)
                    $wipQty = 0;
                    $inProgressOrders = ProductionOrder::where('status', 'in_progress')
                        ->whereHas('steps', function ($q) use ($step) {
                            $q->where('workflow_step_id', $step->id)->where('status', 'in_progress');
                        })->get();

                    foreach ($inProgressOrders as $o) {
                        $wipQty += $o->target_quantity;
                    }

                    $reworkBacklog = max(0, $totalFailed - $totalReworked);

                    $stepsData[] = [
                        'step_id' => $step->id,
                        'name' => $step->name,
                        'step_order' => $step->step_order,
                        'estimated_time' => $step->estimated_time,
                        'labor_cost' => (float)$step->labor_cost,
                        'output_product' => $outputProduct,
                        'inputs' => $inputs,
                        'wip_active_steps' => $activeCount,
                        'wip_qty' => $wipQty,
                        'passed_qty' => $totalPassed,
                        'failed_qty' => $totalFailed,
                        'reworked_qty' => $totalReworked,
                        'rework_backlog_qty' => $reworkBacklog,
                    ];
                }
            }
        }

        // 3. Get all semi-finished products for overview
        $semiFinishedProducts = WarehouseProduct::where('type', 'semi_finished')
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'code' => $p->code,
                    'quantity' => (float)$p->quantity,
                    'shelf' => $p->shelf ?: 'Chưa xếp kệ',
                ];
            });

        return response()->json([
            'templates' => $templates,
            'selected_template_id' => $templateId,
            'selected_template' => $selectedTemplate,
            'steps' => $stepsData,
            'semi_finished_products' => $semiFinishedProducts,
        ]);
    }
}
