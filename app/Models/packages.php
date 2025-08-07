<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class packages extends Model
{
    use HasFactory;

    protected $table = 'packages';

    protected $guarded = [];


    public function destinations()
    {
        return $this->belongsToMany(destinations::class, 'package_destination','package_id', 'destination_id');
    }

    public function bookings()
    {
        return $this->hasMany(bookings::class);
    }
}
