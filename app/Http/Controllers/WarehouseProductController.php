<?php

namespace App\Http\Controllers;

use App\Models\WarehouseCategory;
use App\Models\WarehouseProduct;
use App\Models\WarehouseProductLocation;
use Illuminate\Http\Request;

class WarehouseProductController extends Controller
{
    /**
     * Lấy tất cả danh mục (cha kèm con)
     */
    public function categories(Request $request)
    {
        $categories = WarehouseCategory::whereNull('parent_id')
            ->with('children')
            ->get();

        return response()->json($categories);
    }

    /**
     * Thêm danh mục mới
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'exists:tenant.warehouse_categories,id',
            'type' => 'required|in:parent,child'
        ]);

        if ($validated['type'] === 'child' && !empty($validated['parent_ids'])) {
            $categories = [];
            foreach ($validated['parent_ids'] as $pid) {
                $categories[] = WarehouseCategory::create([
                    'name' => $validated['name'],
                    'parent_id' => $pid
                ]);
            }
            return response()->json($categories, 201);
        } else {
            $category = WarehouseCategory::create([
                'name' => $validated['name'],
                'parent_id' => null
            ]);
            return response()->json([$category], 201);
        }
    }

    /**
     * Lấy tất cả sản phẩm kèm danh mục và vị trí
     */
    public function index(Request $request)
    {
        $products = WarehouseProduct::where('is_bom_only', false)
            ->with(['category', 'category.parent', 'locations.location'])
            ->orderBy('name')
            ->get();

        return response()->json($products);
    }

    /**
     * Thêm sản phẩm mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'code'                  => 'nullable|string|max:100',
            'category_id'           => 'nullable|exists:tenant.warehouse_categories,id',
            'type'                  => 'required|string|in:material,semi_finished,finished',
            'quantity'              => 'nullable|numeric|min:0',
            'new_images.*'          => 'image|max:4096',
            'new_location_images.*' => 'image|max:4096',
            'locations'             => 'nullable',
        ]);

        $imagePaths = [];
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                $path = $file->store('products', 'public');
                $imagePaths[] = '/storage/' . $path;
            }
        }

        $locationImagePaths = [];
        if ($request->hasFile('new_location_images')) {
            foreach ($request->file('new_location_images') as $file) {
                $path = $file->store('locations', 'public');
                $locationImagePaths[] = '/storage/' . $path;
            }
        }

        $product = WarehouseProduct::create([
            'name'            => $validated['name'],
            'code'            => $validated['code'] ?? null,
            'category_id'     => $validated['category_id'] ?? null,
            'type'            => $validated['type'] ?? 'material',
            'quantity'        => $validated['quantity'] ?? 0.00,
            'images'          => $imagePaths,
            'location_images' => $locationImagePaths,
            // Legacy columns (can be null now)
            'zone' => '', 'shelf' => '', 'compartment' => 0,
        ]);

        // Lưu các vị trí
        $locations = json_decode($request->input('locations', '[]'), true);
        if (is_array($locations)) {
            foreach ($locations as $loc) {
                $locId = is_array($loc) ? ($loc['id'] ?? $loc['location_id'] ?? null) : $loc;
                if ($locId) {
                    WarehouseProductLocation::create([
                        'product_id'  => $product->id,
                        'location_id' => $locId,
                    ]);
                }
            }
        }

        $product->load(['category', 'category.parent', 'locations.location']);
        return response()->json($product, 201);
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update(Request $request, $id)
    {
        $product = WarehouseProduct::findOrFail($id);

        $validated = $request->validate([
            'name'                     => 'required|string|max:255',
            'code'                     => 'nullable|string|max:100',
            'category_id'              => 'nullable|exists:tenant.warehouse_categories,id',
            'type'                     => 'required|string|in:material,semi_finished,finished',
            'quantity'                 => 'nullable|numeric|min:0',
            'existing_images'          => 'nullable|array',
            'new_images.*'             => 'image|max:4096',
            'existing_location_images' => 'nullable|array',
            'new_location_images.*'    => 'image|max:4096',
            'locations'                => 'nullable',
        ]);

        $imagePaths = $request->input('existing_images', []);

        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                $path = $file->store('products', 'public');
                $imagePaths[] = '/storage/' . $path;
            }
        }

        $locationImagePaths = $request->input('existing_location_images', []);
        if ($request->hasFile('new_location_images')) {
            foreach ($request->file('new_location_images') as $file) {
                $path = $file->store('locations', 'public');
                $locationImagePaths[] = '/storage/' . $path;
            }
        }

        $product->update([
            'name'            => $validated['name'],
            'code'            => $validated['code'] ?? null,
            'category_id'     => $validated['category_id'] ?? null,
            'type'            => $validated['type'] ?? 'material',
            'quantity'        => $validated['quantity'] ?? 0.00,
            'images'          => $imagePaths,
            'location_images' => $locationImagePaths,
        ]);

        // Sync vị trí: xóa cũ, thêm mới
        $product->locations()->delete();
        $locations = json_decode($request->input('locations', '[]'), true);
        if (is_array($locations)) {
            foreach ($locations as $loc) {
                $locId = is_array($loc) ? ($loc['id'] ?? $loc['location_id'] ?? null) : $loc;
                if ($locId) {
                    WarehouseProductLocation::create([
                        'product_id'  => $product->id,
                        'location_id' => $locId,
                    ]);
                }
            }
        }

        $product->load(['category', 'category.parent', 'locations.location']);
        return response()->json($product);
    }

    /**
     * Xóa sản phẩm
     */
    public function destroy($id)
    {
        $product = WarehouseProduct::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Đã xóa sản phẩm']);
    }
}
