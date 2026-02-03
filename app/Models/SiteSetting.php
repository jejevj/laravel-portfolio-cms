<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_title',
        'theme_color',
        'favicon',
        'footer_text',
        'author_name',
        'author_url',
    ];
}
