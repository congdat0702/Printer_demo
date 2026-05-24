<?php

namespace App\Http\Controllers;

use App\Models\QcRecord;
use App\Models\ProductionOrderStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QcRecordController extends Controller
{
    /**
     * Index of QC Records
     */
    public function index()
    {
        $records = QcRecord::with('orderStep.workflowStep', 'orderStep.order.workflow.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($records);
    }

    /**
     * Store a standalone or update QC Record
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'production_order_step_id' => 'required|exists:tenant.production_order_steps,id',
            'passed_qty'               => 'required|integer|min:0',
            'failed_qty'               => 'required|integer|min:0',
            'notes'                    => 'nullable|string',
        ]);

        $step = ProductionOrderStep::findOrFail($validated['production_order_step_id']);

        $record = DB::connection('tenant')->transaction(function () use ($validated, $step) {
            $record = QcRecord::create($validated);

            // Also update the step actual quantity
            $step->update([
                'actual_quantity' => $validated['passed_qty'] + $validated['failed_qty']
            ]);

            return $record;
        });

        return response()->json([
            'message' => 'Lưu kết quả QC thành công!',
            'record'  => $record
        ]);
    }

    /**
     * Update an existing QC record
     */
    public function update(Request $request, $id)
    {
        $record = QcRecord::findOrFail($id);

        $validated = $request->validate([
            'passed_qty' => 'sometimes|integer|min:0',
            'failed_qty' => 'sometimes|integer|min:0',
            'notes'      => 'nullable|string',
        ]);

        DB::connection('tenant')->transaction(function () use ($record, $validated) {
            $record->update($validated);

            $step = ProductionOrderStep::find($record->production_order_step_id);
            if ($step) {
                $step->update([
                    'actual_quantity' => $record->passed_qty + $record->failed_qty
                ]);
            }
        });

        return response()->json([
            'message' => 'Cập nhật kết quả QC thành công!',
            'record'  => $record
        ]);
    }
}
