<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPreference extends Model
{
    protected $fillable = [
        'student_id', 'max_budget', 'preferred_campus', 'preferred_area',
        'gender_preference', 'preferred_amenities'
    ];

    protected $casts = [
        'preferred_amenities' => 'array',
    ];
}
