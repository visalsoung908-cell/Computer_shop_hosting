<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY payment_status
            ENUM('unpaid', 'pending', 'paid', 'failed', 'refunded')
            NOT NULL DEFAULT 'unpaid'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY payment_status
            ENUM('unpaid', 'paid', 'failed', 'refunded')
            NOT NULL DEFAULT 'unpaid'
        ");
    }
};