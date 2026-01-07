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
        Schema::create('customers', function (Blueprint $table) {
          $table->id();
          $table->string('name', 100);
      
          $table->foreignId('car_id')->nullable()->constrained()->nullOnDelete();
          $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
      
          $table->string('phone', 20)->unique();
          $table->string('email', 100)->unique()->nullable();
      
          $table->dateTime('registration_date')->useCurrent();
      
          $table->enum('account_status', ['active', 'suspended', 'locked'])
                ->default('active');
      
          $table->integer('login_attempts')->default(0);
          $table->dateTime('lock_until')->nullable();
      
          $table->enum('customer_type', ['individual', 'company'])
                ->default('individual');
      
          $table->timestamps();
      
          $table->index('phone');
          $table->index('account_status');
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
