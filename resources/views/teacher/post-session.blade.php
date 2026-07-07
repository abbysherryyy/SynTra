@extends('layouts.app')

@section('title', 'Session Complete')

@section('page_title', 'Session Complete!')

@section('content')
<div class="flex items-center justify-center min-h-[80vh]">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl w-full">

        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                <i class="fas fa-trophy text-3xl text-green-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-green-600 mb-1">Session Complete!</h2>
            <p class="text-gray-500">{{ $student->student_code }} finished all activities!</p>
        </div>

        <form method="POST" action="{{ route('session.post-save', $student) }}">
            @csrf

            <!-- Display planned info -->
            <div class="bg-gray-50 rounded-xl p-4 mb-5">
                <p class="text-sm text-gray-500 mb-1">Planned Target Skill:</p>
                <p class="font-medium text-gray-800">{{ $preProgress->target_skill }}</p>

                @if($preProgress->pre_notes)
                <p class="text-sm text-gray-500 mt-2 mb-1">What to observe:</p>
                <p class="text-sm text-gray-600">{{ $preProgress->pre_notes }}</p>
                @endif

                @if($preProgress->goals)
                <p class="text-sm text-gray-500 mt-2 mb-1">Goals:</p>
                <p class="text-sm text-gray-600">{{ $preProgress->goals }}</p>
                @endif
            </div>

            <!-- Rating -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rating <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-3 flex-wrap">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" required class="hidden peer">
                        <div class="rating-star p-3 rounded-xl border-2 border-gray-200 hover:border-[#FFD166] peer-checked:bg-[#FFD166] peer-checked:border-[#FFD166] transition text-center min-w-[60px]">
                            <i class="fas fa-star text-xl {{ $i <= 3 ? 'text-gray-300' : 'text-[#FFD166]' }} peer-checked:text-white"></i>
                            <p class="text-xs mt-1 peer-checked:text-white">
                                @if($i == 1) Poor
                                @elseif($i == 2) Fair
                                @elseif($i == 3) Average
                                @elseif($i == 4) Good
                                @else Excellent
                                @endif
                            </p>
                        </div>
                    </label>
                    @endfor
                </div>
            </div>

            <!-- Post notes / How did it go -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    How did it go? (Notes)
                </label>
                <textarea name="post_notes" rows="3"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                          placeholder="How did the student perform? Did they meet the goals? Any challenges?"></textarea>
            </div>

            <!-- What worked well -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    What worked well? ✨
                </label>
                <textarea name="what_worked" rows="2"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                          placeholder="e.g., The visual timer really helped! Student loved the stickers"></textarea>
            </div>

            <!-- What can improve -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    What can improve next time? 📈
                </label>
                <textarea name="improvements" rows="2"
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                          placeholder="e.g., Add more reward options, shorter activities"></textarea>
            </div>

            <!-- Syni Tip -->
            <div class="bg-[#7FD6C2]/20 rounded-xl p-4 mb-6 flex items-center gap-3">
                <div class="text-3xl">☁️</div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Syni says:</p>
                    <p class="text-sm text-gray-600">Great job! Recording progress helps track improvement over time!</p>
                </div>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl text-center hover:bg-gray-300 transition">
                    Skip
                </a>
                <button type="submit" class="flex-1 bg-green-500 text-white py-3 rounded-xl hover:bg-green-600 transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Save & Complete
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .rating-star {
        transition: all 0.2s ease;
    }
    .rating-star:hover {
        transform: scale(1.05);
    }
</style>
@endsection
