<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
class OtpCode extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'customer_id',
        'phone_number',
        'email',
        'code',
        'otp_type',
        'status',
        'verification_attempts',
        'max_attempts',
        'is_used',
        'expires_at',
        'verified_at',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_used' => 'boolean',
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /* ===================== */
    /* Relations */
    /* ===================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /* ===================== */
    /* Helpers */
    /* ===================== */

    public function isExpired(): bool
    {
        return now()->greaterThan($this->expires_at);
    }

    public function canAttempt(): bool
    {
        return $this->verification_attempts < $this->max_attempts;
    }

    public function markExpired(): void
    {
        $this->update(['status' => 'expired']);
    }

    public function markVerified(): void
    {
        $this->update([
            'status' => 'verified',
            'is_used' => true,
            'verified_at' => now(),
        ]);
    }

    public function incrementAttempts(): void
    {
        $this->increment('verification_attempts');

        if (!$this->canAttempt()) {
            $this->update(['status' => 'revoked']);
        }
    }
}