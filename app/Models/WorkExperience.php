<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    protected $fillable = [
        'company',
        'role',
        'date_range',
        'description',
        'testimonial_id',
        'sort_order',
    ];

    public function testimonial()
    {
        return $this->belongsTo(Testimonial::class);
    }
}
