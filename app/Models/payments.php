<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payments extends Model
{
    use HasFactory;
    protected $guarded = [];




    public function booking() {
    return $this->belongsTo(bookings::class);
}

}
