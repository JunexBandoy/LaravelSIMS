<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         DB::table('enrollment')->insert([
            [
                'student_id' => 1,
                'subject_id' => 1,
                'school_year' => '2026-2027',
                'semester' => '1st Semester',
                'status' => 'Enrolled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 1,
                'subject_id' => 2,
                'school_year' => '2026-2027',
                'semester' => '1st Semester',
                'status' => 'Enrolled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 2,
                'subject_id' => 1,
                'school_year' => '2026-2027',
                'semester' => '1st Semester',
                'status' => 'Enrolled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 2,
                'subject_id' => 3,
                'school_year' => '2026-2027',
                'semester' => '1st Semester',
                'status' => 'Enrolled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
