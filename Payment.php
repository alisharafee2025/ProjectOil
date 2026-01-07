<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
    protected $fillable = [
        'payment_number',
        'order_id',
        'invoice_id',
        'customer_id',
        'amount',
        'refunded_amount',
        'payment_method',
        'payment_status',
        'currency',
        'payment_gateway',
        'transaction_reference',
        'gateway_response',
        'collected_by',
        'branch_id',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'amount'            => 'decimal:2',
        'refunded_amount'   => 'decimal:2',
        'payment_date'      => 'datetime',
        'gateway_response'  => 'array',
    ];

    /* ================= العلاقات ================= */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
public function notifications()
{
    return $this->morphMany(Notification::class, 'notifiable');
}
  /*  public function branch()
    {
        return $this->belongsTo(Branch::class);
    }*/
}