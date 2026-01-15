<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('name');
            $table->string('unit');
            $table->integer('weight')->nullable();       // ✅ Ditambahkan agar sesuai dengan model
            $table->integer('price');
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(5); // ✅ Tambahan stok minimum
            $table->string('sku')->nullable();           // ✅ Ditambahkan agar sesuai dengan model
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
}
