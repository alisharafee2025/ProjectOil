<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'assignment_type',
        'assigned_by',
        'distance_km',
        'estimated_minutes',
        'actual_minutes',
        'assigned_at',
        'responded_at',
        'started_at',
        'completed_at',
        'rejection_reason',
        'notes',
        'priority',
    ];

    protected $casts = [
        'distance_km'        => 'decimal:2',
        'estimated_minutes' => 'integer',
        'actual_minutes'    => 'integer',
        'assigned_at'       => 'datetime',
        'responded_at'      => 'datetime',
        'started_at'        => 'datetime',
        'completed_at'      => 'datetime',
    ];

    /* ================= العلاقات ================= */

    // الطلب
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // الفني
    public function technician()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // من قام بالإسناد
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
public function notifications()
{
    return $this->morphMany(Notification::class, 'notifiable');
}    
}