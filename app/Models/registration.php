<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $primaryKey = 'registration_id';

    protected $fillable = [
        'user_id',
        'scholarship_id',
        'applied_at',
        'status',
        'document',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    // Relasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi dengan scholarship
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class, 'scholarship_id');
    }

    // Relasi dengan verification
    public function verification()
    {
        return $this->hasOne(Verification::class, 'registration_id');
    }
}
