<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'listing_id',
        'admin_id',
        'inspection_date',
        'image_path',
        'result',
        'remarks',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}