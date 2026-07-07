@extends('layouts.parent')

@section('title', 'Home Routines')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800">📋 Home Routines</h2>
        <p class="text-gray-500">View and complete home routines for {{ $student->student_code }}</p>
    </div>

    <!-- Routines Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-list-check text-[#7FD6C2]"></i>
                Your Home Routines
            </h3>
            <div class="text-sm text-gray-500">
                @php
                    $total = $routines->count();
                    $completed = $routines->where('is_completed', true)->count();
                    $pending = $total - $completed;
                @endphp
                <span class="text-green-600">{{ $completed }}</span> completed,
                <span class="text-yellow-600">{{ $pending }}</span> pending
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Activity</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Instructions</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Due Date</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Status</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500 w-32">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routines as $routine)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-6 text-sm font-medium text-gray-800">{{ $routine->activity_name }}</td>
                        <td class="py-3 px-6 text-sm text-gray-600 max-w-xs">{{ $routine->instructions ?? '—' }}</td>
                        <td class="py-3 px-6 text-sm text-gray-500">{{ $routine->due_date ? date('M d, Y', strtotime($routine->due_date)) : '—' }}</td>
                        <td class="py-3 px-6">
                            @if($routine->is_completed)
                                <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    ✅ Done
                                </span>
                            @else
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                    ⏳ Pending
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-6">
                            @if(!$routine->is_completed)
                                <form method="POST" action="{{ route('parent.routines.mark-done', $routine) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="bg-[#7FD6C2] hover:bg-[#6BC5B0] text-white px-4 py-1.5 rounded-lg text-sm transition flex items-center gap-1.5">
                                        <i class="fas fa-check"></i> Done
                                    </button>
                                </form>
                            @else
                                <span class="text-sm text-green-500">✅ Completed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📋</div>
                            <p>No home routines assigned yet.</p>
                            <p class="text-sm">Check back later for new routines from your teacher!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100 text-sm text-gray-500">
            Showing {{ $routines->count() }} routines
        </div>
    </div>
</div>
@endsection
