@extends('layouts.admin')

@section('title', 'Parent Details')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.parents.index') }}" class="text-[#5B8DEF] hover:underline flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Parents
        </a>
    </div>

    <!-- Parent Info -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-[#7FD6C2]/20 flex items-center justify-center text-3xl">
                <i class="fas fa-user-friends text-[#7FD6C2]"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $parent->name }}</h2>
                <p class="text-gray-500">{{ $parent->email }}</p>
                <div class="flex items-center gap-4 mt-2">
                    <span class="text-sm bg-[#5B8DEF]/10 text-[#5B8DEF] px-3 py-1 rounded-full">
                        <i class="fas fa-user-graduate"></i> Child: <span class="font-medium">{{ $parent->student->student_code ?? 'Unassigned' }}</span>
                    </span>
                    <span class="text-sm bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        <i class="fas fa-check-circle"></i> Active
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Parent Details -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">👤 Parent Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Full Name</p>
                <p class="text-gray-800 font-medium">{{ $parent->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-gray-800 font-medium">{{ $parent->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-gray-800 font-medium">{{ $parent->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Child</p>
                <p class="text-gray-800 font-medium">{{ $parent->student->student_code ?? 'Unassigned' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Teacher</p>
                <p class="text-gray-800 font-medium">{{ $parent->student->teacher->name ?? 'Unassigned' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Joined</p>
                <p class="text-gray-800 font-medium">{{ date('M d, Y', strtotime($parent->created_at)) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
