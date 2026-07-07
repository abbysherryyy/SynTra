@extends('layouts.parent')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-[#7FD6C2] to-[#5B8DEF] rounded-2xl p-6 text-white">
        <div class="flex items-center gap-4">
            <div class="text-6xl">{{ $student->avatar ?? '👧' }}</div>
            <div>
                <h2 class="text-2xl font-bold">Welcome, {{ $parent->name }}! 👋</h2>
                <p class="text-white/80">Here's {{ $student->student_code }}'s progress</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $progressCount ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#5B8DEF]/10 rounded-full flex items-center justify-center text-2xl text-[#5B8DEF]">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Average Rating</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($avgRating ?? 0, 1) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#FFD166]/20 rounded-full flex items-center justify-center text-2xl text-[#FFD166]">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Routines Done</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $completedRoutines ?? 0 }}/{{ $totalRoutines ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#7FD6C2]/20 rounded-full flex items-center justify-center text-2xl text-[#7FD6C2]">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Routines -->
    @if(isset($recentRoutines) && $recentRoutines->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-clock text-[#7FD6C2]"></i>
                Recent Home Routines
            </h3>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach($recentRoutines as $routine)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-800">{{ $routine->activity_name }}</p>
                    <p class="text-sm text-gray-500">Due: {{ $routine->due_date ? date('M d, Y', strtotime($routine->due_date)) : 'No due date' }}</p>
                </div>
                <div>
                    @if($routine->is_completed)
                        <span class="text-sm bg-green-100 text-green-700 px-3 py-1 rounded-full">✅ Done</span>
                    @else
                        <a href="{{ route('parent.routines') }}" class="text-sm bg-[#5B8DEF] text-white px-3 py-1 rounded-full hover:bg-[#4A7BD6] transition">
                            View
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
