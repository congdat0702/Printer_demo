<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WarehouseCategory;
use App\Models\WarehouseProduct;
use App\Models\WarehouseProductBom;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo các danh mục chính khớp với 3 loại của bạn
        $catMaterial = WarehouseCategory::create(['name' => 'Nguyên liệu']);
        $catSemiFinished = WarehouseCategory::create(['name' => 'Bán thành phẩm']);
        $catFinished = WarehouseCategory::create(['name' => 'Thành phẩm']);

        // 2. Định nghĩa danh sách sản phẩm mẫu theo yêu cầu
        $products = [
            // A. NGUYÊN LIỆU (material)
            [
                'name' => 'Điện trở 10K',
                'code' => 'RES10K',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 1000.0,
                'shelf' => 'Kệ A1'
            ],
            [
                'name' => 'Chip dán',
                'code' => 'CHIP01',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 1000.0,
                'shelf' => 'Kệ A1'
            ],
            [
                'name' => 'IC nguồn',
                'code' => 'IC001',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 50.0, // Cố tình để 50 cái (cần 100) để kích hoạt trạng thái báo thiếu 50!
                'shelf' => 'Kệ A2'
            ],
            [
                'name' => 'PCB6 thô',
                'code' => 'PCB6RAW',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 150.0, // Cần 100 -> Đủ
                'shelf' => 'Kệ A2'
            ],
            [
                'name' => 'Chì',
                'code' => 'CHI01',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 120.0, // Cần 100 -> Đủ
                'shelf' => 'Kệ B1'
            ],
            [
                'name' => 'Vỏ nhựa',
                'code' => 'VO01',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 120.0, // Cần 100 -> Đủ
                'shelf' => 'Kệ B2'
            ],
            [
                'name' => 'Tem',
                'code' => 'TEM01',
                'category_id' => $catMaterial->id,
                'type' => 'material',
                'quantity' => 120.0, // Cần 100 -> Đủ
                'shelf' => 'Kệ B2'
            ],

            // B. BÁN THÀNH PHẨM (semi_finished)
            [
                'name' => 'PCBA chưa hàn chì',
                'code' => 'PCBA6-A',
                'category_id' => $catSemiFinished->id,
                'type' => 'semi_finished',
                'quantity' => 0.0,
                'shelf' => 'Kệ C1'
            ],
            [
                'name' => 'PCBA đã gắn chip',
                'code' => 'PCBA6-B',
                'category_id' => $catSemiFinished->id,
                'type' => 'semi_finished',
                'quantity' => 0.0,
                'shelf' => 'Kệ C2'
            ],
            [
                'name' => 'Mạch test OK',
                'code' => 'PCBA6-C',
                'category_id' => $catSemiFinished->id,
                'type' => 'semi_finished',
                'quantity' => 0.0,
                'shelf' => 'Kệ C3'
            ],

            // C. THÀNH PHẨM (finished)
            [
                'name' => 'Mạch tạo ẩm PCB6',
                'code' => 'PCB6-F',
                'category_id' => $catFinished->id,
                'type' => 'finished',
                'quantity' => 0.0,
                'shelf' => 'Kệ D1'
            ],
        ];

        $productMap = [];
        foreach ($products as $item) {
            $prod = WarehouseProduct::create([
                'name' => $item['name'],
                'code' => $item['code'],
                'category_id' => $item['category_id'],
                'type' => $item['type'],
                'quantity' => $item['quantity'],
                'zone' => 'Khu A',
                'shelf' => $item['shelf'],
                'compartment' => 1
            ]);
            // Ánh xạ bằng mã code
            $productMap[$item['code']] = $prod;
        }

        // 3. Thiết lập BOM Công thức mẫu theo mô tả
        
        // a. PCBA6-A cần: PCB6RAW x1, Chip dán (CHIP01) x6, IC nguồn (IC001) x1
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-A']->id,
            'component_id' => $productMap['PCB6RAW']->id,
            'quantity' => 1.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-A']->id,
            'component_id' => $productMap['CHIP01']->id,
            'quantity' => 6.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-A']->id,
            'component_id' => $productMap['IC001']->id,
            'quantity' => 1.0,
        ]);

        // b. PCBA6-B cần: PCBA6-A x1, Điện trở 10K (RES10K) x6, Chì (CHI01) x1
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-B']->id,
            'component_id' => $productMap['PCBA6-A']->id,
            'quantity' => 1.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-B']->id,
            'component_id' => $productMap['RES10K']->id,
            'quantity' => 6.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCBA6-B']->id,
            'component_id' => $productMap['CHI01']->id,
            'quantity' => 1.0,
        ]);

        // c. PCB6-F cần: PCBA6-B x1, Vỏ nhựa (VO01) x1, Tem (TEM01) x1
        WarehouseProductBom::create([
            'product_id' => $productMap['PCB6-F']->id,
            'component_id' => $productMap['PCBA6-B']->id,
            'quantity' => 1.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCB6-F']->id,
            'component_id' => $productMap['VO01']->id,
            'quantity' => 1.0,
        ]);
        WarehouseProductBom::create([
            'product_id' => $productMap['PCB6-F']->id,
            'component_id' => $productMap['TEM01']->id,
            'quantity' => 1.0,
        ]);
    }
}
