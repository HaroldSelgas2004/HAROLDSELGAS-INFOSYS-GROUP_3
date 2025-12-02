<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Check if user is a landlord */
    public function isLandlord(): bool
    {
        return $this->role === 'landlord';
    }

    /** Check if user is a tenant */
    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    /** Relationship to Tenant */
    public function tenant()
    {
        return $this->hasOne(Tenant::class, 'user_id');
    }

    /** Notifications */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /** Activity Logs */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
