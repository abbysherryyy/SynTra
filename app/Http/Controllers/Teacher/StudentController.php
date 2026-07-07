<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_code' => 'required|string|max:255',
            'avatar' => 'nullable|string'
        ]);

        Student::create([
            'student_code' => $request->student_code,
            'avatar' => $request->avatar ?? '👧',
            'teacher_id' => Auth::id(),
            'created_at_date' => now()
        ]);

        return redirect()->back()->with('success', 'Student added successfully!');
    }
}
