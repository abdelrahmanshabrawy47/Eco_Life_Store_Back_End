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
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->update('cascade');
            $table->foreignId('address_id')->constrained('addresses')->onDelete('cascade')->update('cascade');
            $table->string('order_number')->unique()->comment('Unique order number for tracking');
            $table->string('status')->default('pending')->comment('Current status of the order (e.g., pending, processing, completed, canceled)');
            $table->string('payment_method')->nullable()->comment('Payment method used for the order (e.g., credit card, PayPal, cash on delivery)');
            $table->string('payment_status')->default('unpaid')->comment('Payment status of the order (e.g., unpaid, paid, refunded)');
            $table->decimal('total_amount', 10, 2)->comment('Total amount for the order');
            $table->decimal('discount',10, 2)->default(0)->comment('Discount applied to the order');
            $table->decimal('shipping_fee', 10, 2)->default(0)->comment('Shipping fee for the order');
            $table->decimal('total', 10, 2)->comment('Total amount after applying discount and adding shipping fee');
            $table->timestamp('placed_at')->nullable()->comment('Timestamp when the order was placed');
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
