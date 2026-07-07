<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('teacher')->get();
        $teachers = Teacher::all();
        return view('admin.students.index', compact('students', 'teachers'));
    }

    public function edit(Student $student)
    {
        $teachers = Teacher::all();
        return response()->json([
            'student' => $student,
            'teachers' => $teachers
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_code' => 'required|string|unique:students,student_code',
            'teacher_id' => 'required|exists:teachers,id',
            'avatar' => 'required|in:👦,👧',
        ]);

        Student::create([
            'student_code' => $request->student_code,
            'teacher_id' => $request->teacher_id,
            'avatar' => $request->avatar,
            'created_at_date' => now(),
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully!');
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'student_code' => 'required|string|unique:students,student_code,' . $student->id,
            'teacher_id' => 'required|exists:teachers,id',
            'avatar' => 'required|in:👦,👧',
        ]);

        $student->update([
            'student_code' => $request->student_code,
            'teacher_id' => $request->teacher_id,
            'avatar' => $request->avatar,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully!');
    }

    public function show(Student $student)
    {
        $progress = $student->progress()->with('teacher')->orderBy('session_date', 'desc')->get();
        $avgRating = $student->progress()->avg('rating');
        $totalSessions = $student->progress()->count();

        return view('admin.students.show', compact('student', 'progress', 'avgRating', 'totalSessions'));
    }
}
