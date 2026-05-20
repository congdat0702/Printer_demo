<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WarehouseController extends Controller
{
    public function switchWarehouse(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $user = Auth::user();
        $user->current_warehouse_id = $request->warehouse_id;
        $user->save();

        return redirect()->back();
    }
}
