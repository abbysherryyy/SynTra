<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{

    public function index()
    {
        $teachers = Teacher::withCount('students')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function edit(Teacher $teacher)
    {
        return response()->json($teacher);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'password' => 'required|min:8',
            'role' => 'required|in:teacher,therapist,admin',
            'lock_code' => 'nullable|string|size:4'
        ]);

        Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'lock_code' => $request->lock_code ?? '1234',
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added successfully!');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'role' => 'required|in:teacher,therapist,admin',
            'lock_code' => 'nullable|string|size:4'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'lock_code' => $request->lock_code ?? '1234',
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->id === Auth::id()) {
            return redirect()->route('admin.teachers.index')->with('error', 'You cannot delete your own account.');
        }

        $teacher->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully!');
    }

    public function show(Teacher $teacher)
    {
        $students = $teacher->students;
        return view('admin.teachers.show', compact('teacher', 'students'));
    }
}
