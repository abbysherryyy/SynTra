@extends('layouts.parent')

@section('title', 'Progress')

@section('content')
<div class="space-y-6">
    <!-- Header with Report Button -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📊 Progress Tracking</h2>
            <p class="text-gray-500">View {{ $student->student_code }}'s progress</p>
        </div>
        <a href="{{ route('parent.progress.generate') }}"
           class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-file-pdf"></i> Generate Report
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSessions }}</p>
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
    </div>

    <!-- Progress Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-list-ol text-[#5B8DEF]"></i>
                Session History
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Date</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Target Skill</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Rating</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Teacher</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($progress as $record)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-6 text-sm text-gray-600">{{ date('M d, Y', strtotime($record->session_date)) }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-800">{{ $record->target_skill ?? '—' }}</td>
                        <td class="py-3 px-6">
                            <div class="flex gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= $record->rating ? 'text-[#FFD166]' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">{{ $record->teacher->name ?? 'Unknown' }}</td>
                        <td class="py-3 px-6 text-sm text-gray-500 max-w-xs truncate">{{ $record->post_notes ?? $record->notes ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📋</div>
                            <p>No sessions recorded yet.</p>
                            <p class="text-sm">Sessions will appear here once your child starts.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100 text-sm text-gray-500">
            Showing {{ $progress->count() }} sessions
        </div>
    </div>
</div>
@endsection
