<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('payment_number', 50)->unique();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()
                  ->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->constrained();

            $table->decimal('amount', 10, 2);
            $table->decimal('refunded_amount', 10, 2)->default(0);

            $table->enum('payment_method', [
                'cash',
                'credit_card',
                'debit_card',
                'bank_transfer',
                'mobile_wallet',
                'cheque',
                'points',
                'voucher'
            ]);

            $table->enum('payment_status', [
                'pending',
                'completed',
                'failed',
                'refunded',
                'partially_refunded',
                'cancelled',
                'on_hold'
            ])->default('pending');

            $table->string('currency', 3)->default('SAR');
            $table->string('payment_gateway', 50)->nullable();
            $table->string('transaction_reference', 100)->nullable();
            $table->json('gateway_response')->nullable();

            $table->foreignId('collected_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('branch_id')->constrained();

            $table->dateTime('payment_date')->useCurrent();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('payment_status');
            $table->index('payment_date');
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};