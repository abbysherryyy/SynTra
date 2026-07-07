<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Progress;
use App\Models\ParentPortalModel;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();

        // Total Students
        $students = Student::where('teacher_id', $teacherId)->get();
        $totalStudents = $students->count();

        // Today's Sessions (completed sessions today)
        $todaySessions = Progress::where('teacher_id', $teacherId)
            ->where('status', 'completed')
            ->whereDate('session_date', today())
            ->count();

        // Avg Rating This Week (from completed sessions)
        $avgRating = Progress::where('teacher_id', $teacherId)
            ->where('status', 'completed')
            ->whereBetween('session_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->avg('rating');

        $avgRating = $avgRating ? number_format($avgRating, 1) : '—';

        // Pending Parent Tasks
        $pendingTasks = ParentPortalModel::where('teacher_id', $teacherId)
            ->where('is_completed', 0)
            ->count();

        return view('teacher.dashboard', compact(
            'students',
            'totalStudents',
            'todaySessions',
            'avgRating',
            'pendingTasks'
        ));
    }
}
