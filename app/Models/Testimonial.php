<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'photo',
        'rating',
        'text',
        'context',
        'sort_order',
    ];
}
