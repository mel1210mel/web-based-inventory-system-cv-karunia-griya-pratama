<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                'kode_barang'      => 'BRG-0001',
                'name'             => 'Besi',
                'sku'              => 'SKU-BESI',
                'price'            => 5000,
                'unit'             => 'kg',
                'stok'             => 10,
                'supplier_user_id' => 1, // pastikan ID supplier = 1 ada di tabel users
            ],
            [
                'kode_barang'      => 'BRG-0002',
                'name'             => 'Kertas',
                'sku'              => 'SKU-KERTAS',
                'price'            => 2000,
                'unit'             => 'lembar',
                'stok'             => 15,
                'supplier_user_id' => 1,
            ],
            [
                'kode_barang'      => 'BRG-0003',
                'name'             => 'Kardus',
                'sku'              => 'SKU-KARDUS',
                'price'            => 1500,
                'unit'             => 'box',
                'stok'             => 20,
                'supplier_user_id' => 1,
            ],
            [
                'kode_barang'      => 'BRG-0004',
                'name'             => 'Plastik',
                'sku'              => 'SKU-PLASTIK',
                'price'            => 1000,
                'unit'             => 'kg',
                'stok'             => 25,
                'supplier_user_id' => 1,
            ],
            [
                'kode_barang'      => 'BRG-0005',
                'name'             => 'Logam',
                'sku'              => 'SKU-LOGAM',
                'price'            => 8000,
                'unit'             => 'kg',
                'stok'             => 5,
                'supplier_user_id' => 1,
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
