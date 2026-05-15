<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecipientToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('recipient_name', 100)->nullable()->after('user_id');
            $table->string('recipient_phone', 20)->nullable()->after('recipient_name');
            $table->text('notes')->nullable()->after('shipping_address');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'recipient_phone', 'notes']);
        });
    }
}
