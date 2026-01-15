<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSupplierUserIdToProductReturnsTable extends Migration
{
    public function up()
    {
        Schema::table('product_returns', function (Blueprint $table) {
            // Tambahkan kolom terlebih dahulu
            $table->unsignedBigInteger('supplier_user_id')->nullable()->after('item_id');

            // Baru tetapkan foreign key-nya
            $table->foreign('supplier_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('product_returns', function (Blueprint $table) {
            $table->dropForeign(['supplier_user_id']);
            $table->dropColumn('supplier_user_id');
        });
    }
}
