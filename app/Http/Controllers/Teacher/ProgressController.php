<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Progress;
use App\Models\Schedule;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    // Main progress page - shows plan form + history
    public function index(Student $student)
    {
        // Get active plan (status = 'planned')
        $activePlan = Progress::where('student_id', $student->id)
            ->where('teacher_id', Auth::id())
            ->where('status', 'planned')
            ->first();

        // Get completed history
        $historyRecords = Progress::where('student_id', $student->id)
            ->where('teacher_id', Auth::id())
            ->where('status', 'completed')
            ->orderBy('session_date', 'desc')
            ->get();

        return view('teacher.progress', compact('student', 'activePlan', 'historyRecords'));
    }

    // Save a new plan (pre-session)
    public function savePlan(Request $request, Student $student)
    {
        $request->validate([
            'target_skill' => 'required|string|max:255',
            'pre_notes' => 'nullable|string',
            'goals' => 'nullable|string'
        ]);

        // Delete any existing pending plans for this student
        Progress::where('student_id', $student->id)
            ->where('teacher_id', Auth::id())
            ->where('status', 'planned')
            ->delete();

        // Create new plan
        $plan = Progress::create([
            'student_id' => $student->id,
            'teacher_id' => Auth::id(),
            'session_date' => now(),
            'target_skill' => $request->target_skill,
            'pre_notes' => $request->pre_notes,
            'goals' => $request->goals,
            'status' => 'planned'
        ]);

        return redirect()->back()->with('success', 'Session plan created! Click "Start Session" when ready.');
    }

    // Edit an existing plan
    public function updatePlan(Request $request, Student $student, Progress $plan)
    {
        $request->validate([
            'target_skill' => 'required|string|max:255',
            'pre_notes' => 'nullable|string',
            'goals' => 'nullable|string'
        ]);

        $plan->update([
            'target_skill' => $request->target_skill,
            'pre_notes' => $request->pre_notes,
            'goals' => $request->goals
        ]);

        return redirect()->back()->with('success', 'Plan updated!');
    }

    // Cancel/delete a plan
    public function cancelPlan(Student $student, Progress $plan)
    {
        $plan->delete();
        return redirect()->back()->with('success', 'Plan cancelled. You can create a new plan.');
    }

    // Start session from the plan
    public function startFromPlan(Student $student, Progress $plan)
    {
        // Update plan status to 'in_progress'
        $plan->update(['status' => 'in_progress']);

        // Redirect to ready-to-start screen instead of directly to session
        return redirect()->route('session.ready', $student);
        
        // Get schedule and activities
        $schedule = Schedule::where('student_id', $student->id)->where('is_active', true)->first();

        if (!$schedule) {
            $schedule = Schedule::create([
                'name' => $student->student_code . "'s Schedule",
                'student_id' => $student->id,
                'is_active' => true
            ]);
        }

        $activities = $schedule->activities()->orderBy('order_position')->get();

        // Create default activities if none exist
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

        // Generate lock code
        $lockCode = rand(1000, 9999);

        // Store session data
        session([
            'session_lock_code' => $lockCode,
            'session_student_id' => $student->id,
            'session_progress_id' => $plan->id,
            'session_activities' => $activities->toArray(),
            'session_current_index' => 0
        ]);

        $className = $student->student_code . "'s Class";

        return view('student.session', compact('student', 'activities', 'lockCode', 'className'));
    }
}
