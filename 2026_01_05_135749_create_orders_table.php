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
      
          $table->string('order_number', 50)->unique();
      
          $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
          $table->foreignId('car_id')->constrained()->cascadeOnDelete();
          $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
      
          $table->enum('status', [
              'pending', 'accepted', 'assigned', 'on_way',
              'in_progress', 'completed', 'cancelled'
          ])->default('pending');
      
          $table->dateTime('preferred_time')->nullable();
          $table->dateTime('actual_start_time')->nullable();
          $table->dateTime('actual_end_time')->nullable();
      
          $table->text('address');
          $table->decimal('latitude', 10, 8)->nullable();
          $table->decimal('longitude', 11, 8)->nullable();
      
          $table->enum('payment_method', ['cash', 'card', 'wallet'])->default('cash');
          $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                ->default('pending');
      
          $table->text('customer_notes')->nullable();
          $table->decimal('estimated_price', 10, 2)->nullable();
          $table->decimal('final_price', 10, 2)->nullable();
      
          $table->timestamps();
      
          $table->index('status');
          $table->index('payment_status');
          $table->index('created_at');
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
