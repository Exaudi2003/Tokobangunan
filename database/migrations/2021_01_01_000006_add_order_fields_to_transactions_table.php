<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderFieldsToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->text('shipping_address')->nullable()->after('total');
            $table->string('tracking_number')->nullable()->after('shipping_address');
            $table->string('order_status')->default('pending')->after('tracking_number');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['shipping_address', 'tracking_number', 'order_status']);
        });
    }
}
