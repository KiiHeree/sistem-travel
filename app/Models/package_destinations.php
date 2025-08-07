<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class package_destinations extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $table = 'package_destination';
    protected $fillable = [
        'package_id',
        'destination_id'
    ];

}
