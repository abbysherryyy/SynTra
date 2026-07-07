<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ParentSeeder extends Seeder
{
    public function run(): void
    {
        $student = DB::table('students')->first();

        if ($student) {
            DB::table('parents')->insert([
                'name' => 'Test Parent',
                'email' => 'parent@example.com',
                'password' => Hash::make('password'),
                'student_id' => $student->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
