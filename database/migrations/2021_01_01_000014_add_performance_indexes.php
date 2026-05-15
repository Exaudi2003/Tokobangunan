<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['category_id', 'created_at'], 'idx_products_category_created');
            $table->index(['category_id', 'price'], 'idx_products_category_price');
            $table->index(['category_id', 'name'], 'idx_products_category_name');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->index('order_status', 'idx_transactions_order_status');
            $table->index(['user_id', 'created_at'], 'idx_transactions_user_created');
        });

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->index(['product_id', 'transaction_id'], 'idx_tdetails_product_transaction');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_category_created');
            $table->dropIndex('idx_products_category_price');
            $table->dropIndex('idx_products_category_name');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('idx_transactions_order_status');
            $table->dropIndex('idx_transactions_user_created');
        });

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropIndex('idx_tdetails_product_transaction');
        });
    }
}
