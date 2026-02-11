<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('courses')->insert([
            [
                'title' => 'Laravel Basics',
                'author' => 'John Doe',
                'rating' => 4.5,
                'reviews' => 100,
                'hours' => 12,
                'lectures' => 20,
                'level' => 'Beginner',
                'price' => 199.99,
                'image' => 'course1.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Advanced PHP',
                'author' => 'Jane Smith',
                'rating' => 4.8,
                'reviews' => 250,
                'hours' => 20,
                'lectures' => 35,
                'level' => 'Advanced',
                'price' => 299.99,
                'image' => 'course2.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
