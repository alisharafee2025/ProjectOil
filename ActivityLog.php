<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false; // لأننا نستخدم created_at فقط

    protected $fillable = [
        'user_id',
        'activity_type',
        'activity',
        'description',
        'details',
        'ip_address',
        'user_agent',
        'status',
        'severity',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'details' => 'array',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /** المستخدم (إن وجد) */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ===================== */
    /* Helpers (اختياري) */
    /* ===================== */

    public static function log(array $data): self
    {
        return self::create(array_merge([
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ], $data));
    }
}