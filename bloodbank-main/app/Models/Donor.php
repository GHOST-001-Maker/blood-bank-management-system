<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blood_type',
        'last_donation_date',
        'medical_conditions',
        'age',
        'gender',
        'city',
        'is_available',
    ];

    protected $casts = [
        'last_donation_date' => 'date',
        'is_available'       => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
