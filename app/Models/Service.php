<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'name',
        'description',
        'price',
        'price_unit',
        'icon',
        'image'
    ];
}