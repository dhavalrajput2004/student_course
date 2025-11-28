<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Student;

class StudentCourseSeeder extends Seeder
{
    public function run(): void
    {
        Student::factory()->count(10)->create()->each(function ($student) {
            $courses = Course::inRandomOrder()->take(rand(2, 4))->get();
            $student->courses()->attach($courses);
        });

        Course::factory()->count(5)->create();
    }
}
