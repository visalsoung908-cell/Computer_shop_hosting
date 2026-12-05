<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Customer
            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Amount
            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('discount', 12, 2)->default(0);

            $table->decimal('delivery_amount', 12, 2)->default(0);

            $table->decimal('total_amount', 12, 2)->default(0);

            // Order Status
            $table->enum('status', [
                'pending',
                'confirmed',
                'delivered',
                'cancelled'
            ])->default('pending');

            // Payment
            $table->enum('payment_method', [
                'aba_qr'
            ])->default('aba_qr');

            $table->enum('payment_status', [
                'unpaid',
                'paid',
                'failed',
                'refunded'
            ])->default('unpaid');

            // Order Date
            $table->dateTime('order_date')->useCurrent();

            // Customer Contact
            $table->string('phone', 20);

            // Delivery Address
            $table->string('city');

            $table->text('address');

            // Customer Note
            $table->text('note')->nullable();

            // Order Status Dates
            $table->dateTime('confirmed_at')->nullable();

            $table->dateTime('delivered_at')->nullable();

            $table->dateTime('cancelled_at')->nullable();

            // created_at / updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};