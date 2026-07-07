<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Activity;
use App\Models\ActivityLibrary;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function edit(Student $student)
    {
        $schedule = Schedule::where('student_id', $student->id)->where('is_active', true)->first();

        if (!$schedule) {
            $schedule = Schedule::create([
                'name' => $student->student_code . "'s Schedule",
                'student_id' => $student->id,
                'is_active' => true
            ]);
        }

        $activities = $schedule->activities()->orderBy('order_position')->get();
        $libraryActivities = ActivityLibrary::where('is_custom', false)->orderBy('name')->get();

        return view('teacher.schedule', compact('student', 'schedule', 'activities', 'libraryActivities'));
    }

    public function save(Request $request, Student $student)
    {
        $activities = $request->activities;

        $schedule = Schedule::where('student_id', $student->id)->where('is_active', true)->first();

        if (!$schedule) {
            $schedule = Schedule::create([
                'name' => $student->student_code . "'s Schedule",
                'student_id' => $student->id,
                'is_active' => true
            ]);
        }

        Activity::where('schedule_id', $schedule->id)->delete();

        foreach ($activities as $index => $activity) {
            Activity::create([
                'name' => $activity['name'],
                'icon' => $activity['icon'] ?? '📋',
                'duration' => $activity['duration'],
                'order_position' => $index + 1,
                'schedule_id' => $schedule->id
            ]);
        }

        return response()->json(['success' => true]);
    }
}
