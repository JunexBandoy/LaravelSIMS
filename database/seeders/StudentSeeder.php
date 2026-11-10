<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table('stundent')->insert([
            [
                'first_name' => 'Juan',
                'middle_name' => 'Santos',
                'last_name' => 'Dela Cruz',
                'course' => 'BS Information Technology',
                'year_level' => '1st Year',
                'address' => 'Bislig City, Surigao del Sur',
                'email' => 'juan@example.com',
                'phone' => '09123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Pedro',
                'middle_name' => null,
                'last_name' => 'Garcia',
                'course' => 'BS Computer Science',
                'year_level' => '2nd Year',
                'address' => 'Tagbina, Surigao del Sur',
                'email' => 'pedro@example.com',
                'phone' => '09987654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
