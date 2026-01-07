<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
  use HasFactory , HasApiTokens;

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    protected $fillable = [
        'role_id',
        'branch_id',
        'name',
        'email',
        'phone',
        'password',
        'status',
        'license_number',
        'experience_years'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'last_location_update' => 'datetime',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
public function assignments()
{
    return $this->hasMany(Assignment::class, 'user_id');
}

public function assignedTasks()
{
    return $this->hasMany(Assignment::class, 'assigned_by');
}
/*
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    */
}