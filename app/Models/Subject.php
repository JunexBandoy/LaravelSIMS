<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'subject';

    protected $fillable = [
        'subject_name',
        'subject_code',
        'description',
        'units',
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'subject_id');
    }
}