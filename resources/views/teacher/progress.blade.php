@extends('layouts.app')

@section('title', 'Progress Tracking')

@section('page_title', 'Progress Tracking')

@section('content')
<div class="space-y-6">

    <!-- Student Info Header -->
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="text-6xl">{{ $student->avatar ?? '👧' }}</div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $student->student_code }}</h2>
                <p class="text-gray-500">Plan sessions and track progress</p>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- PLAN SECTION -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-clipboard-list text-[#5B8DEF]"></i>
                Session Plan
            </h3>
            @if($activePlan)
            <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                <i class="fas fa-check-circle"></i> Planned
            </span>
            @endif
        </div>

        @if($activePlan)
        <!-- Show existing plan with Start button -->
        <div class="bg-gradient-to-r from-[#5B8DEF]/5 to-[#7FD6C2]/5 rounded-xl p-5">
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Target Skill</p>
                    <p class="font-medium text-gray-800">{{ $activePlan->target_skill }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">What to observe</p>
                    <p class="text-sm text-gray-600">{{ $activePlan->pre_notes ?? '—' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500 mb-1">Goals</p>
                    <p class="text-sm text-gray-600">{{ $activePlan->goals ?? '—' }}</p>
                </div>
            </div>

            <div class="flex gap-3 mt-4">
                <!-- Edit Plan Button -->
                <button onclick="openEditModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition flex items-center gap-2">
                    <i class="fas fa-edit"></i> Edit Plan
                </button>

                <!-- Cancel Plan Button -->
                <form method="POST" action="{{ route('progress.cancel-plan', [$student, $activePlan]) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition flex items-center gap-2" onclick="return confirm('Cancel this plan?')">
                        <i class="fas fa-trash-alt"></i> Cancel
                    </button>
                </form>

                <!-- Start Session Button -->
                <a href="{{ route('progress.start-from-plan', [$student, $activePlan]) }}"
                   class="flex-1 bg-[#FFD166] text-gray-800 py-2 rounded-xl text-center font-medium hover:bg-[#E8C250] transition flex items-center justify-center gap-2">
                    <i class="fas fa-play"></i> Start Session
                </a>
            </div>
        </div>

        <!-- Edit Plan Modal -->
        <div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
            <div class="bg-white rounded-2xl p-6 max-w-lg w-full mx-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">Edit Plan</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                <form method="POST" action="{{ route('progress.update-plan', [$student, $activePlan]) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Target Skill *</label>
                        <input type="text" name="target_skill" value="{{ $activePlan->target_skill }}" required
                               class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">What to observe</label>
                        <textarea name="pre_notes" rows="2" class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">{{ $activePlan->pre_notes }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Goals</label>
                        <textarea name="goals" rows="2" class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">{{ $activePlan->goals }}</textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#5B8DEF] text-white py-2 rounded-xl">Save Changes</button>
                </form>
            </div>
        </div>

        @else
        <!-- Show form to create new plan -->
        <form method="POST" action="{{ route('progress.save-plan', $student) }}">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        What skill are we working on? <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="target_skill" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                           placeholder="e.g., Transition between activities, Following instructions">
                    <p class="text-xs text-gray-400 mt-1">This will be the focus of your session</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        What should I observe?
                    </label>
                    <textarea name="pre_notes" rows="3"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                              placeholder="Watch for: number of prompts needed, reaction to timer, emotional state..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Session Goals
                    </label>
                    <textarea name="goals" rows="3"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                              placeholder="What do you hope to achieve? e.g., Complete 4 activities with only 1 prompt"></textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-4">
                <button type="submit" class="bg-[#5B8DEF] text-white px-6 py-2 rounded-xl hover:bg-[#4A7BD6] transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Plan
                </button>
            </div>
        </form>

        <!-- Syni Tip -->
        <div class="bg-[#FFD166]/20 rounded-xl p-4 mt-4 flex items-center gap-3">
            <div class="text-3xl">☁️</div>
            <div>
                <p class="text-sm font-medium text-gray-700">Syni says:</p>
                <p class="text-sm text-gray-600">Plan your session first, then click Start when the student arrives!</p>
            </div>
        </div>
        @endif
    </div>

    <!-- HISTORY SECTION -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-[#7FD6C2]"></i>
            Session History
        </h3>

        @if($historyRecords->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Date</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Target Skill</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Rating</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Notes</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historyRecords as $record)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 cursor-pointer" onclick="toggleDetails({{ $record->id }})">
                        <td class="py-3 px-4 text-sm">{{ $record->session_date->format('M d, Y') }}</td>                        <td class="py-3 px-4 text-sm font-medium">{{ Str::limit($record->target_skill, 30) }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= $record->rating ? 'text-[#FFD166]' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600 max-w-xs truncate">{{ Str::limit($record->post_notes ?? '—', 40) }}</td>
                        <td class="py-3 px-4">
                            <button class="text-[#5B8DEF] text-sm">
                                <i class="fas fa-chevron-down" id="icon-{{ $record->id }}"></i>
                            </button>
                        </td>
                    </tr>
                    <tr id="details-{{ $record->id }}" class="hidden bg-gray-50">
                        <td colspan="5" class="py-3 px-4">
                            <div class="grid md:grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs text-gray-500">What was observed:</p>
                                    <p class="text-gray-700">{{ $record->pre_notes ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Goals:</p>
                                    <p class="text-gray-700">{{ $record->goals ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Post-session notes:</p>
                                    <p class="text-gray-700">{{ $record->post_notes ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">What worked well:</p>
                                    <p class="text-gray-700">{{ $record->what_worked ?? '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Improvements for next time:</p>
                                    <p class="text-gray-700">{{ $record->improvements ?? '—' }}</p>
                                </div>
                            </div>
                         </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Average Rating Summary -->
        @php
            $avgRating = $historyRecords->avg('rating');
            $totalSessions = $historyRecords->count();
        @endphp

        <div class="mt-6 p-4 bg-gradient-to-r from-[#5B8DEF]/10 to-[#7FD6C2]/10 rounded-xl">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <p class="text-sm text-gray-500">Average Rating</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($avgRating, 1) }} / 5.0</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Sessions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalSessions }}</p>
                </div>
                <div>
                    <div class="flex gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-2xl {{ $i <= round($avgRating) ? 'text-[#FFD166]' : 'text-gray-200' }}"></i>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-8">
            <div class="text-6xl mb-4">📊</div>
            <p class="text-gray-500">No past sessions yet.</p>
            <p class="text-sm text-gray-400">Create a plan and start your first session!</p>
        </div>
        @endif
    </div>
</div>

<script>
function openEditModal() {
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}

function toggleDetails(id) {
    const detailsRow = document.getElementById(`details-${id}`);
    const icon = document.getElementById(`icon-${id}`);
    if (detailsRow.classList.contains('hidden')) {
        detailsRow.classList.remove('hidden');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    } else {
        detailsRow.classList.add('hidden');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    }
}

// Close modal when clicking outside
document.getElementById('editModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>
@endsection
