<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['student_id', 'listing_id'];

    public function listing()
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }
}
