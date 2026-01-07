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
        Schema::create('users', function (Blueprint $table) {
          $table->id();
      
         /* $table->foreignId('role_id')->constrained()->cascadeOnDelete();*/
          $table->foreignId('role_id')
      ->nullable()
      ->constrained();
          $table->foreignId('branch_id')->nullable()
                ->constrained()->nullOnDelete();
      
          $table->string('name', 100);
          $table->string('email', 100)->unique();
          $table->string('phone', 20)->unique()->nullable();
      
          $table->string('password');
      
          $table->enum('status', [
              'active', 'inactive', 'suspended', 'on_leave'
          ])->default('active');
      
          // بيانات الفني
          $table->string('license_number', 50)->nullable();
          $table->integer('experience_years')->nullable();
      
          $table->decimal('rating_avg', 3, 2)->default(0);
          $table->integer('total_assignments')->default(0);
          $table->integer('completed_assignments')->default(0);
      
          // الموقع
          $table->decimal('last_latitude', 10, 8)->nullable();
          $table->decimal('last_longitude', 11, 8)->nullable();
          $table->dateTime('last_location_update')->nullable();
      
          $table->timestamps();
      
          $table->index('status');
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
