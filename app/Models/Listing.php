<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = ['landlord_id', 'title', 'description', 'address', 'area',
        'price', 'contact_phone', 'total_slots', 'available_slots', 'gender_preference',
        'amenities', 'image_path', 'status', 'is_verified', 'approved_by', 'approved_at'];

    protected $casts = [
        'amenities' => 'array',
    ];
    
        public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function inspection()
    {
        return $this->hasOne(Inspection::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'listing_id');
    }

}