<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi dengan scholarships (created_by)
    public function createdScholarships()
    {
        return $this->hasMany(Scholarship::class, 'created_by');
    }

    // Relasi dengan registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'user_id');
    }

    // Relasi dengan verifications (verified_by)
    public function verifications()
    {
        return $this->hasMany(Verification::class, 'verified_by');
    }

    // Scope untuk role
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeStaff($query)
    {
        return $query->where('role', 'staff');
    }

    public function scopeApplication($query)
    {
        return $query->where('role', 'application');
    }
}
