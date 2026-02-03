<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'short_bio',
        'avatar_image',
        'hero_image',
        'hero_background',
        'location_country',
        'location_city',
        'age',
        'cv_file',
    ];
}
