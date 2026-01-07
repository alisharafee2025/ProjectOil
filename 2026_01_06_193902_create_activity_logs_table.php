<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('activity_type', 50);
            $table->string('activity', 100);
            $table->text('description')->nullable();

            $table->json('details')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->enum('status', ['success', 'failed', 'warning', 'info'])
                ->default('success');

            $table->enum('severity', ['low', 'medium', 'high', 'critical'])
                ->default('low');

            $table->json('metadata')->nullable();

            $table->timestamp('created_at', 6)->useCurrent();

            $table->index('user_id');
            $table->index('activity_type');
            $table->index('status');
            $table->index('severity');
            $table->index('created_at');
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};