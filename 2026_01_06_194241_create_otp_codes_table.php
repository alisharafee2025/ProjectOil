<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('phone_number', 20);
            $table->string('email', 100)->nullable();

            $table->string('code', 10);

            $table->enum('otp_type', [
                'registration',
                'login',
                'password_reset',
                'phone_verification',
                'email_verification',
                'transaction_verification',
            ]);

            $table->enum('status', [
                'pending',
                'verified',
                'expired',
                'revoked',
            ])->default('pending');

            $table->integer('verification_attempts')->default(0);
            $table->integer('max_attempts')->default(3);
            $table->boolean('is_used')->default(false);

            $table->timestamp('created_at')->useCurrent();
            
            $table->dateTime('expires_at');
            $table->timestamp('verified_at')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();

            $table->index('phone_number');
            $table->index('email');
            $table->index('otp_type');
            $table->index('status');
            $table->index('expires_at');
            $table->index('created_at');
            $table->index('user_id');
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};