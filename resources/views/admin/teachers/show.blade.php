@extends('layouts.admin')

@section('title', 'Teacher Students')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.teachers.index') }}" class="text-[#5B8DEF] hover:underline flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Teachers
        </a>
    </div>

    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-[#5B8DEF]/10 flex items-center justify-center text-3xl">
                <i class="fas fa-chalkboard-teacher text-[#5B8DEF]"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $teacher->name }}</h2>
                <p class="text-gray-500">{{ $teacher->email }}</p>
                <span class="text-xs px-3 py-1 rounded-full
                    @if($teacher->role == 'admin') bg-red-100 text-red-600
                    @elseif($teacher->role == 'therapist') bg-purple-100 text-purple-600
                    @else bg-blue-100 text-blue-600 @endif">
                    {{ ucfirst($teacher->role) }}
                </span>
                <span class="text-sm text-gray-500 ml-3">
                    <i class="fas fa-users"></i> {{ $students->count() }} students
                </span>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">👧 Students Assigned</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500 w-12">#</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Student Code</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Created</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-6 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-800">{{ $student->student_code }}</td>
                        <td class="py-3 px-6 text-sm text-gray-500">{{ date('M d, Y', strtotime($student->created_at_date)) }}</td>
                        <td class="py-3 px-6">
                            <a href="{{ route('admin.students.show', $student) }}" class="text-blue-500 hover:text-blue-700 text-sm" title="View Progress">
                                <i class="fas fa-chart-line"></i> Progress
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📋</div>
                            <p>No students assigned to this teacher yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100 text-sm text-gray-500">
            Showing {{ $students->count() }} students
        </div>
    </div>
</div>
@endsection
