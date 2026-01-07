<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'car_id',
        'branch_id',
        'status',
        'address',
        'estimated_price',
        'final_price'
    ];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }
    public function services()
{
    return $this->hasMany(OrderService::class);
}

    public function car() {
        return $this->belongsTo(Car::class);
    }
    public function assignments()
{
    return $this->hasMany(Assignment::class);
}
// App\Models\Order.php

public function notifications()
{
    return $this->morphMany(Notification::class, 'notifiable');
}
/*
    public function branch() {
        return $this->belongsTo(Branch::class);
    }
    */
}