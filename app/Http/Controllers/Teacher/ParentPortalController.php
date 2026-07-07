<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ParentPortalModel;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentPortalController extends Controller
{
    public function index()
    {
        $students = Student::where('teacher_id', Auth::id())->get();
        $routines = ParentPortalModel::where('teacher_id', Auth::id())
            ->with('student', 'parent')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.parent-portal', compact('students', 'routines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'activity_name' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $student = Student::find($request->student_id);
        $parent = ParentModel::where('student_id', $student->id)->first();

        if (!$parent) {
            return redirect()->back()->with('error', 'This student does not have a parent assigned.');
        }

        ParentPortalModel::create([
            'student_id' => $request->student_id,
            'parent_id' => $parent->id,
            'teacher_id' => Auth::id(),
            'activity_name' => $request->activity_name,
            'instructions' => $request->instructions,
            'due_date' => $request->due_date,
            'is_completed' => false,
        ]);

        return redirect()->route('teacher.parent-portal')->with('success', 'Home routine assigned to parent!');
    }

    public function destroy(ParentPortalModel $routine)
    {
        $routine->delete();
        return redirect()->route('teacher.parent-portal')->with('success', 'Routine deleted successfully!');
    }

    public function markComplete(ParentPortalModel $routine)
    {
        $routine->update([
            'is_completed' => true,
            'completed_date' => now(),
        ]);

        return redirect()->route('teacher.parent-portal')->with('success', 'Routine marked as complete!');
    }

    public function sendReminder(ParentPortalModel $routine)
    {
        // In a real app, this would send an email/SMS notification
        // For now, we'll just show a success message
        return redirect()->route('teacher.parent-portal')->with('success', 'Reminder sent to parent for: ' . $routine->activity_name);
    }
}
