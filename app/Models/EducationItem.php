<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationItem extends Model
{
    protected $fillable = [
        'institution',
        'role',
        'date_range',
        'description',
        'certificate_file',
        'sort_order',
    ];
}
