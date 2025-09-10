<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            ['name' => 'Introduction to Computer Science', 'code' => 'CS101'],
            ['name' => 'Calculus I', 'code' => 'MATH101'],
            ['name' => 'English Literature', 'code' => 'ENG201'],
            ['name' => 'Physics Basics', 'code' => 'PHY101'],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(['code' => $course['code']], $course);
        }
    }
}
