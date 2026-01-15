<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Memanggil seeder untuk users terlebih dahulu
        $this->call([
            UserSeeder::class,
            StockSeeder::class, // Tetap dipanggil juga jika kamu memang perlu data stok awal
        ]);
    }

}
