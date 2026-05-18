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
    public function categories()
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
            'parent_ids.*' => 'exists:warehouse_categories,id',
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
    public function index()
    {
        $products = WarehouseProduct::with(['category', 'category.parent', 'locations'])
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
            'category_id'           => 'nullable|exists:warehouse_categories,id',
            'new_images.*'          => 'image|max:4096',
            'new_location_images.*' => 'image|max:4096',
            'locations'             => 'nullable|string', // JSON string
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
            'category_id'     => $validated['category_id'] ?? null,
            'zone'            => '',
            'shelf'           => '',
            'compartment'     => 0,
            'images'          => $imagePaths,
            'location_images' => $locationImagePaths,
        ]);

        // Lưu các vị trí
        $locations = json_decode($request->input('locations', '[]'), true);
        if (is_array($locations)) {
            foreach ($locations as $loc) {
                WarehouseProductLocation::create([
                    'product_id'  => $product->id,
                    'zone'        => $loc['zone'] ?? '',
                    'shelf'       => $loc['shelf'] ?? '',
                    'compartment' => $loc['compartment'] ?? 0,
                ]);
            }
        }

        $product->load(['category', 'category.parent', 'locations']);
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
            'category_id'              => 'nullable|exists:warehouse_categories,id',
            'existing_images'          => 'nullable|array',
            'new_images.*'             => 'image|max:4096',
            'existing_location_images' => 'nullable|array',
            'new_location_images.*'    => 'image|max:4096',
            'locations'                => 'nullable|string', // JSON string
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
            'category_id'     => $validated['category_id'] ?? null,
            'images'          => $imagePaths,
            'location_images' => $locationImagePaths,
        ]);

        // Sync vị trí: xóa cũ, thêm mới
        $product->locations()->delete();
        $locations = json_decode($request->input('locations', '[]'), true);
        if (is_array($locations)) {
            foreach ($locations as $loc) {
                WarehouseProductLocation::create([
                    'product_id'  => $product->id,
                    'zone'        => $loc['zone'] ?? '',
                    'shelf'       => $loc['shelf'] ?? '',
                    'compartment' => $loc['compartment'] ?? 0,
                ]);
            }
        }

        $product->load(['category', 'category.parent', 'locations']);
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
