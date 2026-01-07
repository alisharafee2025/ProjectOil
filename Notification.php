<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'notification_type',
        'title',
        'message',
        'is_read',
        'priority',
        'channel',
        'metadata',
        'sent_at',
        'read_at',
        'expires_at',
        'action_url',
        'notifiable_type',
        'notifiable_id',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'metadata' => 'array',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /** المستخدم */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** العلاقة polymorphic */
    public function notifiable()
    {
        return $this->morphTo();
    }
}