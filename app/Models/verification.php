<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verification extends Model
{
    use HasFactory;

    protected $primaryKey = 'verification_id';

    protected $fillable = [
        'registration_id',
        'verified_by',
        'note',
        'verification_status',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    // Relasi dengan registration
    public function registration()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    // Relasi dengan user (verifier)
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
