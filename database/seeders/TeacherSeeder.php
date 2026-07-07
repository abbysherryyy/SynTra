<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        // Create teacher
        $teacherId = DB::table('teachers')->insertGetId([
            'name' => 'Sarah Teacher',
            'email' => 'teacher@syntra.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create students
        $students = [
            ['student_code' => 'Child A', 'avatar' => '👧'],
            ['student_code' => 'Child B', 'avatar' => '👦'],
            ['student_code' => 'amir', 'avatar' => '🧒'],
        ];

        foreach ($students as $studentData) {
            DB::table('students')->insert([
                'student_code' => $studentData['student_code'],
                'avatar' => $studentData['avatar'],
                'teacher_id' => $teacherId,
                'created_at_date' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
