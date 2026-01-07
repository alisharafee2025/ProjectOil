<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                  ->constrained('inventory')
                  ->cascadeOnDelete();

            $table->enum('transaction_type', [
                'in',
                'out',
                'adjust',
                'transfer_in',
                'transfer_out',
                'return',
                'damage'
            ]);

            $table->integer('quantity_change');
            $table->integer('new_quantity');

            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_value', 10, 2);

            $table->foreignId('related_order_id')
                  ->nullable()
                  ->constrained('orders')
                  ->nullOnDelete();

            $table->string('reference_number', 50)->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                  ->constrained('users');

            $table->timestamps();

            // Indexes
            $table->index('inventory_id');
            $table->index('transaction_type');
            $table->index('related_order_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};