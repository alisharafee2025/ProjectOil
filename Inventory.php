<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'name',
        'sku',
        'category',
        'quantity',
        'reorder_level',
        'unit_price',
        'selling_price',
        'minimum_quantity',
        'maximum_quantity',
        'last_restocked',
        'expiry_date',
        'is_active',
        'branch_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_restocked' => 'date',
        'expiry_date' => 'date',
    ];

    // مثال علاقة (إن وجد جدول فروع)
    /*public function branch()
    {
        return $this->belongsTo(Branch::class);
    }*/
}