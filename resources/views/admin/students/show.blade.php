@extends('layouts.admin')

@section('title', 'Student Progress')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.students.index') }}" class="text-[#5B8DEF] hover:underline flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Students
        </a>
    </div>

    <!-- Student Info -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="text-6xl">{{ $student->avatar ?? '👧' }}</div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $student->student_code }}</h2>
                <p class="text-gray-500">
                    Teacher: <span class="font-medium">{{ $student->teacher->name ?? 'Unassigned' }}</span>
                </p>
                <p class="text-gray-500">
                    Created: {{ date('M d, Y', strtotime($student->created_at_date)) }}
                </p>
                <div class="flex items-center gap-4 mt-2">
                    <span class="text-sm bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        <i class="fas fa-star"></i> Avg Rating: {{ number_format($avgRating ?? 0, 1) }}/5.0
                    </span>
                    <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                        <i class="fas fa-session"></i> {{ $totalSessions }} sessions
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="flex gap-3 mt-4">
        <form method="POST" action="{{ route('admin.reports.generate') }}" class="inline">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <button type="submit" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
                <i class="fas fa-file-pdf"></i> Generate Report
            </button>
        </form>
    </div>

    <!-- Progress Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">📊 Session History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Date</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Teacher</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Target Skill</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Rating</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Status</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($progress as $record)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-6 text-sm text-gray-600">
                            {{ date('M d, Y', strtotime($record->session_date)) }}
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">
                            {{ $record->teacher->name ?? 'Unknown' }}
                        </td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-800">
                            {{ $record->target_skill ?? '—' }}
                        </td>
                        <td class="py-3 px-6">
                            <div class="flex gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= $record->rating ? 'text-[#FFD166]' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td class="py-3 px-6">
                            @if($record->status == 'completed')
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Completed</span>
                            @elseif($record->status == 'planned')
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Planned</span>
                            @else
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full">{{ $record->status ?? '—' }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-500 max-w-xs truncate">
                            {{ $record->post_notes ?? $record->notes ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📋</div>
                            <p>No sessions recorded for this student yet.</p>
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
