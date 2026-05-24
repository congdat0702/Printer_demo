<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\WarehouseProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Get all stock movements
     */
    public function movements()
    {
        $movements = StockMovement::with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($movements);
    }

    /**
     * Record a manual stock movement
     */
    public function record(Request $request)
    {
        $validated = $request->validate([
            'product_id'     => 'required|exists:tenant.warehouse_products,id',
            'type'           => 'required|in:IN,OUT,WIP,SCRAP',
            'quantity'       => 'required|integer|min:1',
            'reference_type' => 'required|in:production_order,purchase,manual_adjustment,transfer',
            'reference_id'   => 'nullable|integer',
            'notes'          => 'nullable|string',
        ]);

        $product = WarehouseProduct::findOrFail($validated['product_id']);

        DB::connection('tenant')->transaction(function () use ($validated, $product) {
            // Create stock movement record
            StockMovement::create([
                'product_id'     => $validated['product_id'],
                'type'           => $validated['type'],
                'quantity'       => $validated['quantity'],
                'reference_type' => $validated['reference_type'],
                'reference_id'   => $validated['reference_id'] ?? 0,
                'notes'          => $validated['notes'] ?? 'Manual Stock Adjustment',
            ]);

            // Adjust inventory balance
            if ($validated['type'] === 'IN') {
                $product->increment('quantity', $validated['quantity']);
            } elseif ($validated['type'] === 'OUT' || $validated['type'] === 'SCRAP') {
                $product->decrement('quantity', $validated['quantity']);
            }
            // For WIP, we don't automatically adjust the quantity of the raw material,
            // as it might be handled separately or just tracked as WIP.
        });

        return response()->json([
            'message' => 'Ghi nhận giao dịch kho thành công!',
            'product' => $product->fresh()
        ]);
    }
}
