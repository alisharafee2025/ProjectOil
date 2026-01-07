<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            $table->foreignId('service_id')
                  ->constrained('services');

            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);

            // total_price (محسوب تلقائياً)
            $table->decimal('total_price', 10, 2)
                  ->storedAs('unit_price * quantity');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['order_id', 'service_id']);
            $table->index('order_id');
            $table->index('service_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_services');
    }
};