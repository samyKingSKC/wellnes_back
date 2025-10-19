<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    /** @use HasFactory<\Database\Factories\ContentFactory> */
    use HasFactory;

       protected $fillable = [
        'name', 'tagline', 'location', 'phone', 'email',
        'hero_image', 'about_image', 'theme', 'services'
    ];

    protected $casts = [
        'theme' => 'array',
        'services' => 'array',
    ];
}
