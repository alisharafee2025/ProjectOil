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
      Schema::create('services', function (Blueprint $table) {
          $table->id();
      
          $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
      
          $table->string('name', 100);
      
          $table->enum('service_type',[
             'oil_change',
        'filter_change',
        'maintenance',
        'inspection',
        'repair',
        'tire_service',
        'battery_service'
            ])->default('oil_change');
      
          $table->decimal('base_price', 10, 2);
      
          $table->integer('estimated_duration')
                ->comment('بالدقائق');
      
          $table->text('description')->nullable();
      
          $table->json('requirements')->nullable();
      
          $table->boolean('is_available')->default(true);
      
          $table->string('category', 50)->nullable();
      
          $table->timestamps();
      
          $table->index('service_type');
          $table->index('is_available');
          $table->index('category');
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
