<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerIdToProductReturnsTable extends Migration
{
    public function up()
    {
        Schema::table('product_returns', function (Blueprint $table) {
            // Pastikan field ini berada setelah supplier_user_id
            if (!Schema::hasColumn('product_returns', 'customer_id')) {
                $table->unsignedBigInteger('customer_id')->nullable()->after('supplier_user_id');

                $table->foreign('customer_id')
                      ->references('id')->on('users')
                      ->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('product_returns', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
}
