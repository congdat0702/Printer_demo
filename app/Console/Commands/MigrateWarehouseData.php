<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use App\Models\WarehouseCategory;
use App\Models\WarehouseProduct;
use App\Models\WarehouseProductLocation;

class MigrateWarehouseData extends Command
{
    protected $signature = 'warehouse:migrate-data';
    protected $description = 'Migrate existing data to Kho Tổng and seed locations';

    public function handle()
    {
        DB::transaction(function () {
            // 1. Create Kho Tổng
            $khoTong = Warehouse::firstOrCreate(['name' => 'Kho Tổng']);
            Warehouse::firstOrCreate(['name' => 'Kho Chi Nhánh']);
            Warehouse::firstOrCreate(['name' => 'Kho Tầng 2']);

            // 2. Update existing data to Kho Tổng
            User::whereNull('current_warehouse_id')->update(['current_warehouse_id' => $khoTong->id]);
            WarehouseCategory::whereNull('warehouse_id')->update(['warehouse_id' => $khoTong->id]);
            WarehouseProduct::whereNull('warehouse_id')->update(['warehouse_id' => $khoTong->id]);

            // 3. Seed locations based on the old LOCATION_TREE
            $tree = [
                ['id' => 'T1', 'name' => 'Tầng 1', 'shelves' => [
                    ['id' => 'LEFT', 'name' => 'Kệ trái', 'comps' => 5],
                    ['id' => 'RIGHT', 'name' => 'Kệ phải', 'comps' => 5],
                    ['id' => 'DOOR', 'name' => 'Cửa ra vô', 'comps' => 5],
                    ['id' => 'WINDOW', 'name' => 'Cửa sổ', 'comps' => 5],
                    ['id' => 'FLOOR', 'name' => 'Dưới đất', 'comps' => 0],
                ]],
                ['id' => 'CT1', 'name' => 'Cầu thang 1', 'shelves' => []],
                ['id' => 'T2', 'name' => 'Tầng 2', 'shelves' => [
                    ['id' => 'LEFT', 'name' => 'Kệ trái', 'comps' => 5],
                    ['id' => 'RIGHT', 'name' => 'Kệ phải', 'comps' => 5],
                    ['id' => 'DOOR', 'name' => 'Cửa ra vô', 'comps' => 5],
                    ['id' => 'WINDOW', 'name' => 'Cửa sổ', 'comps' => 5],
                    ['id' => 'MIDDLE', 'name' => 'Kệ giữa', 'comps' => 5],
                ]],
                ['id' => 'CT2', 'name' => 'Cầu thang 2', 'shelves' => []],
                ['id' => 'ST', 'name' => 'Sân thượng', 'shelves' => []],
                ['id' => 'CT3', 'name' => 'Cầu thang 3', 'shelves' => [
                    ['id' => 'LEFT', 'name' => 'Kệ trái', 'comps' => 5],
                    ['id' => 'RIGHT', 'name' => 'Kệ phải', 'comps' => 5],
                    ['id' => 'DOOR', 'name' => 'Cửa ra vô', 'comps' => 5],
                    ['id' => 'WINDOW', 'name' => 'Cửa sổ', 'comps' => 5],
                    ['id' => 'FLOOR', 'name' => 'Dưới đất', 'comps' => 0],
                ]],
                ['id' => 'GT3', 'name' => 'Gác Trỏ 3', 'shelves' => []],
            ];

            // For matching old product locations
            $locationMap = []; // 'T1-LEFT-1' => id

            foreach ($tree as $zone) {
                $zoneModel = WarehouseLocation::firstOrCreate([
                    'warehouse_id' => $khoTong->id,
                    'parent_id' => null,
                    'name' => $zone['name']
                ]);
                
                // map zone level
                $locationMap[$zone['id'] . '--0'] = $zoneModel->id;

                foreach ($zone['shelves'] as $shelf) {
                    $shelfModel = WarehouseLocation::firstOrCreate([
                        'warehouse_id' => $khoTong->id,
                        'parent_id' => $zoneModel->id,
                        'name' => $shelf['name']
                    ]);
                    
                    // map shelf level (no comp)
                    $locationMap[$zone['id'] . '-' . $shelf['id'] . '-0'] = $shelfModel->id;

                    if ($shelf['comps'] > 0) {
                        for ($i = 1; $i <= $shelf['comps']; $i++) {
                            $compModel = WarehouseLocation::firstOrCreate([
                                'warehouse_id' => $khoTong->id,
                                'parent_id' => $shelfModel->id,
                                'name' => 'Ngăn ' . $i
                            ]);
                            $locationMap[$zone['id'] . '-' . $shelf['id'] . '-' . $i] = $compModel->id;
                        }
                    }
                }
            }

            // 4. Update product locations
            $productLocs = DB::table('warehouse_product_locations')->get();
            foreach ($productLocs as $loc) {
                $z = $loc->zone ?? '';
                $s = $loc->shelf ?? '';
                $c = $loc->compartment ?? 0;
                $key = $z . '-' . $s . '-' . $c;
                
                // Fallback to closest match if exact not found
                if (isset($locationMap[$key])) {
                    $locId = $locationMap[$key];
                } elseif (isset($locationMap[$z . '-' . $s . '-0'])) {
                    $locId = $locationMap[$z . '-' . $s . '-0'];
                } elseif (isset($locationMap[$z . '--0'])) {
                    $locId = $locationMap[$z . '--0'];
                } else {
                    $locId = null;
                }

                if ($locId) {
                    DB::table('warehouse_product_locations')
                        ->where('id', $loc->id)
                        ->update(['location_id' => $locId]);
                }
            }
        });

        $this->info('Migration completed successfully.');
    }
}
