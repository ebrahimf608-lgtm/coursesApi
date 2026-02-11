<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('instructors')->insert([
            [
                'name' => 'Alice Johnson',
                'job' => 'Frontend Developer',
                'rating' => 4.7,
                'students' => 200,
                'image' => 'instructor1.jpg',
                'email' => 'alice@example.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Bob Smith',
                'job' => 'Backend Developer',
                'rating' => 4.9,
                'students' => 350,
                'image' => 'instructor2.jpg',
                'email' => 'bob@example.com',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
