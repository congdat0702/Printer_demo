<?php

namespace App\Http\Controllers;

use App\Models\WarehouseLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WarehouseLocationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->current_warehouse_id) {
            return response()->json([]);
        }

        return response()->json(WarehouseLocation::getTree());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:tenant.warehouse_locations,id'
        ]);

        $user = Auth::user();
        if (!$user->current_warehouse_id) {
            return response()->json(['error' => 'No active warehouse'], 400);
        }

        $location = WarehouseLocation::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name
        ]);

        return response()->json($location, 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:tenant.warehouse_locations,id'
        ]);

        $location = WarehouseLocation::findOrFail($id);
        
        // Prevent cyclic dependency if needed (basic check)
        if ($request->parent_id == $location->id) {
            return response()->json(['error' => 'Cannot set parent to itself'], 400);
        }

        $location->update([
            'name' => $request->name,
            'parent_id' => $request->parent_id
        ]);

        return response()->json($location);
    }

    public function destroy($id)
    {
        $location = WarehouseLocation::findOrFail($id);
        $location->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
