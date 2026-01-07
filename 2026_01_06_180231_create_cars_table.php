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
        Schema::create('service_orders', function (Blueprint $table) {
    $table->id();

    $table->foreignId('car_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('branch_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->enum('status', [
        'pending', 'approved', 'in_progress', 'completed', 'cancelled'
    ])->default('pending');

    $table->dateTime('scheduled_date');
    $table->dateTime('started_at')->nullable();
    $table->dateTime('completed_at')->nullable();

    $table->decimal('total_price', 10, 2)->default(0);

    $table->text('notes')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
