<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scholarship extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'scholarship_id';

    protected $fillable = [
        'scholarship_name',
        'description',
        'quota',
        'deadline',
        'created_by',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    // Relasi dengan user (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi dengan registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'scholarship_id');
    }

    // Scope untuk beasiswa aktif
    public function scopeActive($query)
    {
        return $query->where('deadline', '>=', now());
    }
}
