<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reviews extends Model
{
    use HasFactory;
    protected $guarded = [];




    public function booking()
    {
        return $this->belongsTo(bookings::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
