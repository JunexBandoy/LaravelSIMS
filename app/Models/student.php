<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //

     protected $table = 'stundent';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'course',
        'year_level',
        'address',
        'email',
        'phone',
    ];

}
