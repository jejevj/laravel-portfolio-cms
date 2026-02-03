<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'label',
        'icon_class',
        'url',
        'sort_order',
    ];
}
