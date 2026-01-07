
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'branch_id',
        'customer_id',
        'brand',
        'model',
        'plate_number',
        'manufacture_year',
        'car_type',
        'engine_capacity',
        'odometer_reading',
        'last_service_date',
        'notes',
    ];

    protected $casts = [
        'manufacture_year' => 'integer',
        'last_service_date' => 'date',
    ];

    /* ================= العلاقات ================= */

    // الفرع
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // صاحب السيارة (العميل)
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // طلبات الصيانة
    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }
   public function notifications()
{
    return $this->morphMany(Notification::class, 'notifiable');
} 
}
