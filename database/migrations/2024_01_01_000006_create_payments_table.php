<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('subscription_plans');
            $table->string('payment_method')->default('mpesa'); // mpesa, paypal, card
            $table->string('billing_cycle')->default('monthly');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('KES');
            $table->string('status')->default('pending'); // pending, completed, failed, cancelled
            // M-Pesa fields
            $table->string('mpesa_phone')->nullable();
            $table->string('mpesa_checkout_request_id')->nullable();
            $table->string('mpesa_merchant_request_id')->nullable();
            $table->string('mpesa_receipt_number')->nullable();
            $table->string('mpesa_transaction_date')->nullable();
            // PayPal fields
            $table->string('paypal_order_id')->nullable();
            $table->string('paypal_payer_id')->nullable();
            $table->string('paypal_capture_id')->nullable();
            // Generic
            $table->string('transaction_id')->nullable();
            $table->text('gateway_response')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
