<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bookings extends Model
{
    use HasFactory;

    protected $guarded = [];




    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(packages::class);
    }

    public function payment()
    {
        return $this->hasOne(payments::class, 'booking_id');
    }

    public function review()
    {
        return $this->hasOne(reviews::class);
    }
}
