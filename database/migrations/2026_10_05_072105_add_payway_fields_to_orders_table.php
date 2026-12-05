<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->string('payway_tran_id', 20)
                ->nullable()
                ->unique()
                ->after('payment_status');

            $table->string('payway_apv', 100)
                ->nullable()
                ->after('payway_tran_id');

            $table->longText('payway_qr')
                ->nullable()
                ->after('payway_apv');

            $table->timestamp('paid_at')
                ->nullable()
                ->after('payway_qr');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['payway_tran_id']);

            $table->dropColumn([
                'payway_tran_id',
                'payway_apv',
                'payway_qr',
                'paid_at',
            ]);
        });
    }
};