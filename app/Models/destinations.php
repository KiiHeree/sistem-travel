<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class destinations extends Model
{
    use HasFactory;
    protected $guarded = [];



    public function category()
    {
        return $this->belongsTo(categories::class);
    }

    public function packages()
    {
        return $this->belongsToMany(packages::class, 'package_destination');
    }
}
