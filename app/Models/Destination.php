<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'destination_name',
        'country',
        'description',
        'cover_image',
        'status',
    ];
}
