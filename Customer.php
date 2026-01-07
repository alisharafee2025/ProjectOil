<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'car_id',
        'branch_id',
        'phone',
        'email',
        'account_status',
        'customer_type',
        'login_attempts',
        'lock_until'
    ];

    protected $casts = [
        'lock_until' => 'datetime',
        'registration_date' => 'datetime',
    ];
/*
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
*/
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}