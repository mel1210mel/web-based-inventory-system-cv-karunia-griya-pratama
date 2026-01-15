<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusAndCustomerIdToStockOutsTable extends Migration
{
    public function up()
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('tanggal_keluar');
            $table->unsignedBigInteger('customer_id')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn(['status', 'customer_id']);
        });
    }
}
