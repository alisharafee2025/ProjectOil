<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('notification_type', [
                'order_created',
                'order_accepted',
                'order_assigned',
                'order_completed',
                'order_cancelled',
                'payment_received',
                'payment_failed',
                'rating_received',
                'technician_assigned',
                'technician_on_way',
                'appointment_reminder',
                'low_stock',
                'system_alert',
                'promotion',
                'announcement',
            ]);

            $table->string('title');
            $table->text('message');

            $table->boolean('is_read')->default(false);

            // Morph relation
            $table->nullableMorphs('notifiable');

            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])
                ->default('medium');

            $table->enum('channel', ['in_app', 'push', 'sms', 'email', 'all'])
                ->default('in_app');

            $table->json('metadata')->nullable();

            $table->timestamp('sent_at')->useCurrent();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->string('action_url', 500)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'is_read']);
            $table->index(['notification_type']);
            $table->index(['sent_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};