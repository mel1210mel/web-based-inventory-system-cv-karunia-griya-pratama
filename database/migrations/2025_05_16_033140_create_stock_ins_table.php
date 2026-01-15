<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockInsTable extends Migration
{
    public function up()
    {
        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->integer('quantity');
            $table->date('tanggal_masuk');
            
            // Untuk admin input
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');

            // Untuk supplier login
            $table->unsignedBigInteger('supplier_user_id')->nullable();
            $table->foreign('supplier_user_id')->references('id')->on('users')->onDelete('set null');

            $table->string('status')->default('pending'); // pending, approved, rejected

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_ins');
    }
}
