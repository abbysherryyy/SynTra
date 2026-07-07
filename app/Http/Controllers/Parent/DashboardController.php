<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Progress;
use App\Models\ParentPortalModel;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $parent = Auth::guard('parent')->user();
        $student = $parent->student;

        $progressCount = Progress::where('student_id', $student->id)->count();
        $avgRating = Progress::where('student_id', $student->id)->avg('rating');
        $totalRoutines = ParentPortalModel::where('student_id', $student->id)->count();
        $completedRoutines = ParentPortalModel::where('student_id', $student->id)->where('is_completed', true)->count();

        // Get recent routines for quick view
        $recentRoutines = ParentPortalModel::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('parent.dashboard', compact('parent', 'student', 'progressCount', 'avgRating', 'totalRoutines', 'completedRoutines', 'recentRoutines'));
    }
}
