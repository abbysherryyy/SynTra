<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index()
    {
        $parents = ParentModel::with('student')->get();
        $students = Student::all();
        return view('admin.parents.index', compact('parents', 'students'));
    }

    public function edit(ParentModel $parent)
    {
        $students = Student::all();
        return response()->json([
            'parent' => $parent,
            'students' => $students
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:parents,email',
            'password' => 'required|min:8',
            'student_id' => 'required|exists:students,id',
            'phone' => 'nullable|string|max:20'
        ]);

        ParentModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'student_id' => $request->student_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.parents.index')->with('success', 'Parent added successfully!');
    }

    public function update(Request $request, ParentModel $parent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:parents,email,' . $parent->id,
            'student_id' => 'required|exists:students,id',
            'phone' => 'nullable|string|max:20'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'student_id' => $request->student_id,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $parent->update($data);

        return redirect()->route('admin.parents.index')->with('success', 'Parent updated successfully!');
    }

    public function destroy(ParentModel $parent)
    {
        $parent->delete();
        return redirect()->route('admin.parents.index')->with('success', 'Parent deleted successfully!');
    }

    public function show(ParentModel $parent)
    {
        return view('admin.parents.show', compact('parent'));
    }
}
