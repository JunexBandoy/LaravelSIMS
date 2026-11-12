<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('subject')->insert([
    [
        'subject_name' => 'Introduction to Computing',
        'subject_code' => 'IT101',
        'description' => 'Introduction to basic computer concepts and information technology.',
        'units' => 3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'subject_name' => 'Programming Fundamentals',
        'subject_code' => 'IT102',
        'description' => 'Fundamentals of programming using basic programming concepts.',
        'units' => 3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'subject_name' => 'Database Management Systems',
        'subject_code' => 'IT103',
        'description' => 'Introduction to database design, SQL, and database management.',
        'units' => 3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'subject_name' => 'Web Development',
        'subject_code' => 'IT104',
        'description' => 'Fundamentals of designing and developing web applications.',
        'units' => 3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
    }
}
