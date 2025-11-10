<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'company_profiles'; 
    protected $fillable = [
        'company_name',
        'email',
        'about',
        'vision',
        'mission',
        'logo'
    ];
}
