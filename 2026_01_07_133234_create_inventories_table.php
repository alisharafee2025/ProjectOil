<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('sku', 50)->unique()->nullable();
            $table->string('category', 50)->nullable();

            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(10);

            $table->decimal('unit_price', 10, 2);
            $table->decimal('selling_price', 10, 2)->nullable();

            $table->unsignedInteger('minimum_quantity')->default(5);
            $table->unsignedInteger('maximum_quantity')->default(100);

            $table->date('last_restocked')->nullable();
            $table->date('expiry_date')->nullable();

            $table->boolean('is_active')->default(true);

            // في حال وجود الفروع
            $table->unsignedBigInteger('branch_id')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('branch_id');
            $table->index('sku');
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};