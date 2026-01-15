<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;

class StockSeeder extends Seeder
{
    public function run()
    {
        // Buat 1 supplier dummy (kalau belum ada)
        $supplier = Supplier::firstOrCreate(
            ['name' => 'Thomas'],
            ['address' => 'Jl. Mawar No. 1', 'phone' => '081234567890']
        );

        // Ambil semua item yang sudah ada
        $items = Item::all();

        // Jika belum ada item, buat item dummy agar tidak kosong
        if ($items->count() === 0) {
            $items = collect([
                [
                    'kode_barang'    => 'BRG-0001',
                    'name'           => 'Besi',
                    'price'          => 5000,
                    'unit'           => 'kg',
                    'stok'           => 100,
                    'stok_minimum'   => 10,
                ],
                [
                    'kode_barang'    => 'BRG-0002',
                    'name'           => 'Kertas',
                    'price'          => 2000,
                    'unit'           => 'rim',
                    'stok'           => 100,
                    'stok_minimum'   => 5,
                ],
                [
                    'kode_barang'    => 'BRG-0003',
                    'name'           => 'Plastik',
                    'price'          => 1000,
                    'unit'           => 'pcs',
                    'stok'           => 100,
                    'stok_minimum'   => 20,
                ],
            ])->map(function ($data) {
                return Item::create($data);
            });
        }

        foreach ($items as $item) {
            // Stok Masuk
            StockIn::create([
                'item_id'        => $item->id,
                'supplier_id'    => $supplier->id,
                'quantity'       => rand(50, 150),
                'tanggal_masuk'  => Carbon::now()->subDays(rand(10, 60)),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // Stok Keluar
            StockOut::create([
                'item_id'         => $item->id, // sebelumnya kamu pakai 'barang_id'
                'receiver_name'   => 'Penerima A',
                'quantity'        => rand(10, 50),
                'tanggal_keluar'  => Carbon::now()->subDays(rand(1, 9)),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
