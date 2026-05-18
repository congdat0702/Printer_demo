<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WarehouseCategory;
use App\Models\WarehouseProduct;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== DANH MỤC CHA =====
        $cat1 = WarehouseCategory::create(['name' => 'Máy bơm nước']);
        $cat2 = WarehouseCategory::create(['name' => 'Thiết bị điện']);
        $cat3 = WarehouseCategory::create(['name' => 'Ống nước & Phụ kiện']);
        $cat4 = WarehouseCategory::create(['name' => 'Van & Khớp nối']);
        $cat5 = WarehouseCategory::create(['name' => 'Bình & Bộ lọc']);

        // ===== DANH MỤC CON =====
        $sub11 = WarehouseCategory::create(['name' => 'Máy bơm Panasonic', 'parent_id' => $cat1->id]);
        $sub12 = WarehouseCategory::create(['name' => 'Máy bơm mini', 'parent_id' => $cat1->id]);
        $sub13 = WarehouseCategory::create(['name' => 'Máy bơm tăng áp', 'parent_id' => $cat1->id]);
        $sub14 = WarehouseCategory::create(['name' => 'Máy bơm chìm', 'parent_id' => $cat1->id]);

        $sub21 = WarehouseCategory::create(['name' => 'Motor & Tụ điện', 'parent_id' => $cat2->id]);
        $sub22 = WarehouseCategory::create(['name' => 'Rơ-le & Công tắc', 'parent_id' => $cat2->id]);
        $sub23 = WarehouseCategory::create(['name' => 'Phao điện', 'parent_id' => $cat2->id]);

        $sub31 = WarehouseCategory::create(['name' => 'Ống PVC', 'parent_id' => $cat3->id]);
        $sub32 = WarehouseCategory::create(['name' => 'Ống nối mềm', 'parent_id' => $cat3->id]);
        $sub33 = WarehouseCategory::create(['name' => 'Keo & Seal', 'parent_id' => $cat3->id]);

        $sub41 = WarehouseCategory::create(['name' => 'Van bi', 'parent_id' => $cat4->id]);
        $sub42 = WarehouseCategory::create(['name' => 'Van 1 chiều', 'parent_id' => $cat4->id]);
        $sub43 = WarehouseCategory::create(['name' => 'Đầu nối & Khớp', 'parent_id' => $cat4->id]);

        $sub51 = WarehouseCategory::create(['name' => 'Bình tích áp', 'parent_id' => $cat5->id]);
        $sub52 = WarehouseCategory::create(['name' => 'Bộ lọc nước', 'parent_id' => $cat5->id]);

        // ===== SẢN PHẨM =====
        $products = [
            ['name' => 'Máy bơm Panasonic 200W',      'category_id' => $sub11->id, 'zone' => 'T1', 'shelf' => 'LEFT', 'compartment' => 1],
            ['name' => 'Máy bơm Panasonic 350W',      'category_id' => $sub11->id, 'zone' => 'T1', 'shelf' => 'LEFT', 'compartment' => 2],
            ['name' => 'Máy bơm Panasonic GP-129JXK', 'category_id' => $sub11->id, 'zone' => 'T1', 'shelf' => 'LEFT', 'compartment' => 3],
            ['name' => 'Bơm mini 12V DC',              'category_id' => $sub12->id, 'zone' => 'T1', 'shelf' => 'RIGHT', 'compartment' => 1],
            ['name' => 'Bơm mini 24V áp lực cao',      'category_id' => $sub12->id, 'zone' => 'T1', 'shelf' => 'RIGHT', 'compartment' => 2],
            ['name' => 'Bơm mini màng 12V',            'category_id' => $sub12->id, 'zone' => 'T1', 'shelf' => 'RIGHT', 'compartment' => 3],
            ['name' => 'Bơm tăng áp Rheem 250W',       'category_id' => $sub13->id, 'zone' => 'T2', 'shelf' => 'LEFT', 'compartment' => 1],
            ['name' => 'Bơm tăng áp Shimizu 300W',     'category_id' => $sub13->id, 'zone' => 'T2', 'shelf' => 'LEFT', 'compartment' => 2],
            ['name' => 'Máy bơm chìm Tsurumi 400W',    'category_id' => $sub14->id, 'zone' => 'T2', 'shelf' => 'LEFT', 'compartment' => 3],
            ['name' => 'Bơm chìm hút giếng Pentax',    'category_id' => $sub14->id, 'zone' => 'T2', 'shelf' => 'RIGHT', 'compartment' => 1],
            ['name' => 'Bơm chìm hồ cá 25W',           'category_id' => $sub14->id, 'zone' => 'T2', 'shelf' => 'RIGHT', 'compartment' => 2],
            ['name' => 'Motor điện 370W',               'category_id' => $sub21->id, 'zone' => 'ST', 'shelf' => 'LEFT', 'compartment' => 1],
            ['name' => 'Tụ điện 25μF',                  'category_id' => $sub21->id, 'zone' => 'ST', 'shelf' => 'LEFT', 'compartment' => 2],
            ['name' => 'Tụ điện 50μF',                  'category_id' => $sub21->id, 'zone' => 'ST', 'shelf' => 'LEFT', 'compartment' => 3],
            ['name' => 'Rơ-le áp suất tự động',         'category_id' => $sub22->id, 'zone' => 'ST', 'shelf' => 'RIGHT', 'compartment' => 1],
            ['name' => 'Công tắc phao chống tràn',      'category_id' => $sub22->id, 'zone' => 'ST', 'shelf' => 'RIGHT', 'compartment' => 2],
            ['name' => 'Phao điện tự động tròn',        'category_id' => $sub23->id, 'zone' => 'ST', 'shelf' => 'RIGHT', 'compartment' => 3],
            ['name' => 'Phao điện vuông cao cấp',       'category_id' => $sub23->id, 'zone' => 'ST', 'shelf' => 'DOOR', 'compartment' => 1],
            ['name' => 'Ống PVC phi 21 (1m)',           'category_id' => $sub31->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 1],
            ['name' => 'Ống PVC phi 27 (1m)',           'category_id' => $sub31->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 2],
            ['name' => 'Ống nối mềm inox 30cm',        'category_id' => $sub32->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 3],
            ['name' => 'Ống nối mềm inox 50cm',        'category_id' => $sub32->id, 'zone' => 'T1', 'shelf' => 'WINDOW', 'compartment' => 1],
            ['name' => 'Keo dán ống nước Bình Minh',   'category_id' => $sub33->id, 'zone' => 'T1', 'shelf' => 'WINDOW', 'compartment' => 2],
            ['name' => 'Seal cơ khí 16mm',             'category_id' => $sub33->id, 'zone' => 'T1', 'shelf' => 'WINDOW', 'compartment' => 3],
            ['name' => 'Van bi đồng 21mm',             'category_id' => $sub41->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 1],
            ['name' => 'Van bi đồng 27mm',             'category_id' => $sub41->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 2],
            ['name' => 'Van 1 chiều 21mm',             'category_id' => $sub42->id, 'zone' => 'T1', 'shelf' => 'DOOR', 'compartment' => 3],
            ['name' => 'Đầu nối ren 27mm',             'category_id' => $sub43->id, 'zone' => 'T2', 'shelf' => 'WINDOW', 'compartment' => 1],
            ['name' => 'Đầu nối nhanh 21mm',           'category_id' => $sub43->id, 'zone' => 'T2', 'shelf' => 'WINDOW', 'compartment' => 2],
            ['name' => 'Bình tích áp 24L Varem',       'category_id' => $sub51->id, 'zone' => 'T2', 'shelf' => 'WINDOW', 'compartment' => 3],
            ['name' => 'Bình tích áp 50L Aquasystem',  'category_id' => $sub51->id, 'zone' => 'T2', 'shelf' => 'DOOR', 'compartment' => 1],
            ['name' => 'Bộ lọc thô đầu nguồn',         'category_id' => $sub52->id, 'zone' => 'T1', 'shelf' => 'WINDOW', 'compartment' => 1],
            ['name' => 'Lõi lọc PP 5 micron',           'category_id' => $sub52->id, 'zone' => 'T1', 'shelf' => 'WINDOW', 'compartment' => 2],
        ];

        foreach ($products as $p) {
            WarehouseProduct::create($p);
        }
    }
}
