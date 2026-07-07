@extends('layouts.app')

@section('title', 'My Reports')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800">📊 My Reports</h2>
        <p class="text-gray-500">View and generate progress reports for your students</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">My Students</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalStudents ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#5B8DEF]/10 rounded-full flex items-center justify-center text-2xl text-[#5B8DEF]">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Sessions This Month</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $sessionsThisMonth ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#7FD6C2]/20 rounded-full flex items-center justify-center text-2xl text-[#7FD6C2]">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Avg Rating</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($avgRating ?? 0, 1) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#FFD166]/20 rounded-full flex items-center justify-center text-2xl text-[#FFD166]">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Progress Table -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-users text-[#5B8DEF]"></i>
            Student Progress Overview
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Student</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Sessions</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Avg Rating</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Last Session</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studentProgress ?? [] as $data)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4">
                            <span class="font-medium text-gray-800">{{ $data['student']->student_code }}</span>
                        </td>
                        <td class="py-3 px-4">{{ $data['sessions'] }}</td>
                        <td class="py-3 px-4">
                            @if($data['avg_rating'])
                                @php
                                    $rating = (float) $data['avg_rating'];
                                    $full = floor($rating);
                                    $half = ($rating - $full) >= 0.5 ? 1 : 0;
                                    $empty = 5 - $full - $half;
                                @endphp
                                @for($i = 1; $i <= $full; $i++)
                                    <span class="text-[#FFD166]">★</span>
                                @endfor
                                @if($half)
                                    <span class="text-[#FFD166]">★</span>
                                @endif
                                @for($i = 1; $i <= $empty; $i++)
                                    <span class="text-gray-300">☆</span>
                                @endfor
                                <span class="text-sm text-gray-500 ml-1">({{ number_format($data['avg_rating'], 1) }})</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-500">
                            {{ $data['last_session'] ? date('M d, Y', strtotime($data['last_session'])) : '—' }}
                        </td>
                        <td class="py-3 px-4">
                            <form method="POST" action="{{ route('teacher.reports.generate') }}" class="inline">
                                @csrf
                                <input type="hidden" name="student_id" value="{{ $data['student']->id }}">
                                <button type="submit" class="text-[#5B8DEF] hover:text-[#4A7BD6] text-sm font-medium">
                                    <i class="fas fa-file-pdf"></i> Generate PDF
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">
                            <i class="fas fa-inbox text-2xl block mb-2"></i>
                            No students assigned to you yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Generate Report with Date Range -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-calendar-alt text-[#5B8DEF]"></i>
            Generate Report with Date Range
        </h3>
        <form method="POST" action="{{ route('teacher.reports.generate') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Student *</label>
                    <select name="student_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="">-- Select Student --</option>
                        @foreach($students ?? [] as $student)
                            <option value="{{ $student->id }}">
                                {{ $student->student_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" name="from_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" name="to_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-6 py-2.5 rounded-xl transition flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i> Generate PDF
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
