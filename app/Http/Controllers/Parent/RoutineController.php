<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\ParentPortalModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoutineController extends Controller
{
    

    public function index()
    {
        $parent = Auth::guard('parent')->user();
        $student = $parent->student;

        $routines = ParentPortalModel::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('parent.routines', compact('routines', 'student'));
    }

    public function markDone(ParentPortalModel $routine)
    {
        // Make sure this routine belongs to the parent's child
        $parent = Auth::guard('parent')->user();
        if ($routine->student_id !== $parent->student_id) {
            abort(403, 'Unauthorized');
        }

        $routine->update([
            'is_completed' => true,
            'completed_date' => now(),
        ]);

        return redirect()->route('parent.routines')->with('success', 'Routine marked as done! Great job! 🎉');
    }
}
