<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number', 50)->unique();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->cascadeOnDelete();

            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('tax_rate', 5, 2)->default(0.15);
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('discount_amount', 10, 2)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();

            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('due_amount', 10, 2)->nullable();

            $table->enum('status', [
                'draft',
                'issued',
                'paid',
                'overdue',
                'cancelled'
            ])->default('draft');

            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();

            $table->string('payment_terms', 100)->nullable();

            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'wallet',
                'online'
            ])->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index('customer_id');
            $table->index('status');
            $table->index('invoice_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};