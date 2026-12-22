<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = ['landlord_id', 'title', 'address', 'price', 'status'];

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function inspection()
    {
        return $this->hasOne(Inspection::class);
    }
}