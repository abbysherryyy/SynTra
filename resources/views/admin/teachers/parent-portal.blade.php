@extends('layouts.app')

@section('title', 'Parent Portal')

@section('page_title', 'Parent Portal')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800">👪 Parent Portal</h2>
        <p class="text-gray-500">Assign and track home routines for parents</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl flex items-center gap-3">
            <i class="fas fa-check-circle text-green-500"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Assign New Routine -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-plus-circle text-[#5B8DEF]"></i>
            Assign New Home Routine
        </h3>

        <form method="POST" action="{{ route('teacher.parent-portal.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student *</label>
                    <select name="student_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->student_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                    <input type="date" name="due_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Activity Name *</label>
                    <input type="text" name="activity_name" required placeholder="e.g., Practice counting to 10" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Instructions (optional)</label>
                    <textarea name="instructions" rows="3" placeholder="Provide instructions for parents..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-6 py-2.5 rounded-xl transition flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Assign to Parent
                </button>
            </div>
        </form>
    </div>

    <!-- Routines Progress -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-chart-simple text-[#7FD6C2]"></i>
                Home Routines Progress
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
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Student</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Activity</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Status</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500">Due Date</th>
                        <th class="text-left py-3 px-6 text-sm font-medium text-gray-500 w-32">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routines as $routine)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-6 text-sm font-medium text-gray-800">{{ $routine->student->student_code ?? 'N/A' }}</td>
                        <td class="py-3 px-6 text-sm text-gray-600">{{ $routine->activity_name }}</td>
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
                        <td class="py-3 px-6 text-sm text-gray-500">{{ $routine->due_date ? date('M d, Y', strtotime($routine->due_date)) : '—' }}</td>
                        <td class="py-3 px-6">
                            <div class="flex gap-2">
                                @if(!$routine->is_completed)
                                    <form method="POST" action="{{ route('teacher.parent-portal.complete', $routine) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700 transition" title="Mark Complete">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('teacher.parent-portal.remind', $routine) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-[#FFD166] hover:text-yellow-600 transition" title="Send Reminder">
                                            <i class="fas fa-bell"></i>
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('teacher.parent-portal.destroy', $routine) }}" class="inline" onsubmit="return confirm('Delete this routine?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📋</div>
                            <p>No home routines assigned yet.</p>
                            <p class="text-sm">Assign a routine to a parent above.</p>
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
