<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Course extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'courses';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
    ];
}
