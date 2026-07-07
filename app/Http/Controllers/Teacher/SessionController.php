<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Progress;

class SessionController extends Controller
{
    public function start(Student $student)
    {
        // Get the student's active schedule with activities
        $schedule = Schedule::where('student_id', $student->id)->where('is_active', true)->first();

        if (!$schedule) {
            // Create a default schedule if none exists
            $schedule = Schedule::create([
                'name' => $student->student_code . "'s Schedule",
                'student_id' => $student->id,
                'is_active' => true
            ]);
        }

        $activities = $schedule->activities()->orderBy('order_position')->get();

        // If no activities, create default ones
        if ($activities->count() == 0) {
            $defaultActivities = [
                ['name' => 'Brush Teeth', 'icon' => '🪥', 'duration' => 3, 'order' => 1],
                ['name' => 'Speech Game', 'icon' => '🎮', 'duration' => 10, 'order' => 2],
                ['name' => 'Snack Time', 'icon' => '🍎', 'duration' => 5, 'order' => 3],
                ['name' => 'Clean Up', 'icon' => '🧹', 'duration' => 2, 'order' => 4],
            ];

            foreach ($defaultActivities as $act) {
                Activity::create([
                    'name' => $act['name'],
                    'icon' => $act['icon'],
                    'duration' => $act['duration'],
                    'order_position' => $act['order'],
                    'schedule_id' => $schedule->id
                ]);
            }

            $activities = $schedule->activities()->orderBy('order_position')->get();
        }

        // Get teacher's lock code from database (or use default 1234)
        $lockCode = Auth::user()->lock_code ?? '1234';

        // Store session data in Laravel session
        session([
            'session_lock_code' => $lockCode,
            'session_student_id' => $student->id,
            'session_schedule_id' => $schedule->id,
            'session_activities' => $activities->toArray(),
            'session_current_index' => 0
        ]);

        $className = $student->student_code . "'s Class";

        return view('student.session', compact('student', 'activities', 'lockCode', 'className'));
    }

    public function readyToStart(Student $student)
    {
        // Get the student's active schedule with activities
        $schedule = Schedule::where('student_id', $student->id)->where('is_active', true)->first();

        if (!$schedule) {
            $schedule = Schedule::create([
                'name' => $student->student_code . "'s Schedule",
                'student_id' => $student->id,
                'is_active' => true
            ]);
        }

        $activities = $schedule->activities()->orderBy('order_position')->get();

        // If no activities, show empty state
        if ($activities->count() == 0) {
            return redirect()->route('progress', $student)->with('error', 'No activities in schedule. Please add some first.');
        }

        $className = $student->student_code . "'s Class";
        $lockCode = Auth::user()->lock_code ?? '1234';

        return view('teacher.ready-to-start', compact('student', 'activities', 'className', 'lockCode'));
    }

    public function getCurrentActivity(Request $request)
    {
        $activities = session('session_activities', []);
        $currentIndex = session('session_current_index', 0);

        if ($currentIndex >= count($activities)) {
            return response()->json(['completed' => true]);
        }

        $currentActivity = $activities[$currentIndex];
        $nextActivity = ($currentIndex + 1 < count($activities)) ? $activities[$currentIndex + 1] : null;

        return response()->json([
            'completed' => false,
            'current_activity' => $currentActivity,
            'next_activity' => $nextActivity,
            'current_index' => $currentIndex + 1,
            'total_activities' => count($activities),
            'lock_code' => session('session_lock_code')
        ]);
    }

    public function completeActivity(Request $request)
    {
        $currentIndex = session('session_current_index', 0);
        $activities = session('session_activities', []);

        // Move to next activity
        $newIndex = $currentIndex + 1;
        session(['session_current_index' => $newIndex]);

        $isComplete = $newIndex >= count($activities);

        return response()->json([
            'success' => true,
            'completed' => $isComplete,
            'next_index' => $newIndex + 1,
            'total' => count($activities)
        ]);
    }

    public function snooze(Request $request)
    {
        // Just return success - timer extension handled by JavaScript
        return response()->json(['success' => true, 'message' => '+1 minute added']);
    }

    public function endSession(Request $request)
    {
        // Clear session data
        session()->forget(['session_lock_code', 'session_student_id', 'session_schedule_id', 'session_activities', 'session_current_index']);

        return response()->json(['success' => true]);
    }

    public function checkLock(Request $request)
    {
        $enteredCode = $request->code;
        $actualCode = session('session_lock_code');

        if ($enteredCode == $actualCode) {
            // Clear session and allow exit
            session()->forget(['session_lock_code', 'session_student_id', 'session_schedule_id', 'session_activities', 'session_current_index']);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Incorrect code']);
    }

    public function postSession(Student $student)
    {
        // Get the most recent in_progress or planned progress for this student
        $preProgress = Progress::where('student_id', $student->id)
            ->where('teacher_id', Auth::id())
            ->whereIn('status', ['in_progress', 'planned'])
            ->latest()
            ->first();

        if (!$preProgress) {
            return redirect()->route('dashboard')->with('error', 'No active session found.');
        }

        return view('teacher.post-session', compact('student', 'preProgress'));
    }

    public function completeSession(Request $request, Student $student)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'post_notes' => 'nullable|string',
            'what_worked' => 'nullable|string',
            'improvements' => 'nullable|string'
        ]);

        // Find the pending progress record
        $progress = Progress::where('student_id', $student->id)
            ->where('teacher_id', Auth::id())
            ->whereIn('status', ['in_progress', 'planned'])
            ->latest()
            ->first();

        if ($progress) {
            $progress->update([
                'rating' => $request->rating,
                'post_notes' => $request->post_notes,
                'what_worked' => $request->what_worked,
                'improvements' => $request->improvements,
                'status' => 'completed'
            ]);
        }

        // Clear session data
        session()->forget(['session_lock_code', 'session_student_id', 'session_progress_id', 'session_activities', 'session_current_index']);

        return redirect()->route('dashboard')->with('success', 'Session completed and progress saved!');
    }
}
