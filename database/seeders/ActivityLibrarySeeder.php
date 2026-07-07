<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $activities = [
            // Literacy
            ['name' => 'Story Time', 'icon' => '📚', 'category' => 'Literacy', 'duration' => 15],
            ['name' => 'Reading', 'icon' => '📖', 'category' => 'Literacy', 'duration' => 15],
            ['name' => 'Writing Practice', 'icon' => '✏️', 'category' => 'Literacy', 'duration' => 10],
            ['name' => 'Phonics', 'icon' => '🔤', 'category' => 'Literacy', 'duration' => 10],

            // Academic
            ['name' => 'Math Blocks', 'icon' => '🔢', 'category' => 'Academic', 'duration' => 20],
            ['name' => 'Counting', 'icon' => '🔟', 'category' => 'Academic', 'duration' => 10],
            ['name' => 'Shapes', 'icon' => '🔺', 'category' => 'Academic', 'duration' => 10],
            ['name' => 'Puzzle Time', 'icon' => '🧩', 'category' => 'Academic', 'duration' => 15],

            // Creative
            ['name' => 'Art & Craft', 'icon' => '🎨', 'category' => 'Creative', 'duration' => 25],
            ['name' => 'Music Time', 'icon' => '🎵', 'category' => 'Creative', 'duration' => 15],
            ['name' => 'Dancing', 'icon' => '💃', 'category' => 'Creative', 'duration' => 10],
            ['name' => 'Drawing', 'icon' => '🖍️', 'category' => 'Creative', 'duration' => 15],

            // Physical
            ['name' => 'Movement Break', 'icon' => '🏃', 'category' => 'Physical', 'duration' => 10],
            ['name' => 'Stretching', 'icon' => '🧘', 'category' => 'Physical', 'duration' => 5],
            ['name' => 'Outdoor Play', 'icon' => '🌳', 'category' => 'Physical', 'duration' => 20],
            ['name' => 'Ball Games', 'icon' => '⚽', 'category' => 'Physical', 'duration' => 15],

            // Sensory
            ['name' => 'Calm Corner', 'icon' => '🧘', 'category' => 'Sensory', 'duration' => 10],
            ['name' => 'Sensory Play', 'icon' => '🎪', 'category' => 'Sensory', 'duration' => 15],
            ['name' => 'Breathing Exercise', 'icon' => '🌬️', 'category' => 'Sensory', 'duration' => 5],

            // Daily Living
            ['name' => 'Brush Teeth', 'icon' => '🪥', 'category' => 'Daily Living', 'duration' => 3],
            ['name' => 'Snack Time', 'icon' => '🍎', 'category' => 'Daily Living', 'duration' => 5],
            ['name' => 'Clean Up', 'icon' => '🧹', 'category' => 'Daily Living', 'duration' => 2],
            ['name' => 'Wash Hands', 'icon' => '🧼', 'category' => 'Daily Living', 'duration' => 2],
        ];

        foreach ($activities as $activity) {
            DB::table('activity_library')->insert([
                'name' => $activity['name'],
                'icon' => $activity['icon'],
                'category' => $activity['category'],
                'duration' => $activity['duration'],
                'is_custom' => false,
                'teacher_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
