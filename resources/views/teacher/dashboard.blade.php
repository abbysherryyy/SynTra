@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner with Syni -->
    <div class="bg-gradient-to-r from-[#5B8DEF] to-[#7FD6C2] rounded-2xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold mb-1">Welcome back, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-white/80">Here's what's happening with your students today.</p>
            </div>
            <div class="text-6xl opacity-20">☁️</div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Students -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Students</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalStudents }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-2xl">
                    👥
                </div>
            </div>
        </div>

        <!-- Today's Sessions -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Today's Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $todaySessions ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#7FD6C2]/20 rounded-full flex items-center justify-center text-2xl">
                    📅
                </div>
            </div>
        </div>

        <!-- Avg Rating This Week -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Avg Rating This Week</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $avgRating ?? '—' }}</p>
                </div>
                <div class="w-12 h-12 bg-[#FFD166]/20 rounded-full flex items-center justify-center text-2xl">
                    ⭐
                </div>
            </div>
        </div>

        <!-- Pending Parent Tasks -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Pending Parent Tasks</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pendingTasks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center text-2xl">
                    👪
                </div>
            </div>
        </div>
    </div>

    <!-- My Students Section -->
    <div>
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4">
            <h3 class="text-xl font-bold text-gray-800">My Students</h3>
            <div class="flex items-center gap-4">
                <!-- ✅ Search Bar -->
                <div class="relative">
                    <input type="text" id="studentSearch"
                           placeholder="🔍 Search student..."
                           class="w-full sm:w-64 border border-gray-300 rounded-xl px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] text-sm">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                </div>
                <span class="text-sm text-gray-500 whitespace-nowrap" id="studentCount">Total: {{ $students->count() }} students</span>
            </div>
        </div>

        @if($students->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="studentGrid">
            @foreach($students as $student)
            <div class="student-card bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all hover:-translate-y-1"
                 data-student="{{ strtolower($student->student_code) }}">
                <!-- Student Avatar Area -->
                <div class="relative">
                    <div class="h-32 bg-gradient-to-br from-[#5B8DEF]/10 to-[#7FD6C2]/10 rounded-t-2xl flex items-center justify-center">
                        <div class="text-7xl">{{ $student->avatar ?? '👧' }}</div>
                    </div>
                    <!-- Status Badge -->
                    <div class="absolute top-3 right-3">
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Active</span>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="p-4">
                    <h4 class="text-lg font-bold text-gray-800 text-center mb-4">{{ $student->student_code }}</h4>

                    <!-- Action Buttons -->
                    <div class="space-y-2">
                        <a href="{{ route('schedule', $student) }}"
                           class="flex items-center justify-center gap-2 w-full bg-[#7FD6C2] text-white py-2.5 rounded-xl text-sm font-medium hover:bg-[#6BC5B0] transition">
                            <i class="fas fa-calendar-day"></i>
                            Schedule
                        </a>
                        <a href="{{ route('progress', $student) }}"
                           class="flex items-center justify-center gap-2 w-full bg-[#5B8DEF] text-white py-2.5 rounded-xl text-sm font-medium hover:bg-[#4A7BD6] transition">
                            <i class="fas fa-chart-line"></i>
                            Progress
                        </a>
                        <a href="{{ route('session.ready', $student) }}"
                           class="flex items-center justify-center gap-2 w-full bg-[#FFD166] text-gray-800 py-2.5 rounded-xl text-sm font-medium hover:bg-[#E8C250] transition">
                            <i class="fas fa-play"></i>
                            Start Session
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- ✅ No Results Message -->
        <div id="noResults" class="hidden text-center py-12">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No students found</h3>
            <p class="text-gray-500">Try searching with a different student code.</p>
        </div>

        @else
        <!-- Empty State with Syni -->
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100">
            <div class="text-8xl mb-4">☁️</div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No students assigned yet</h3>
            <p class="text-gray-500">Students will appear here once they are assigned to you by the admin.</p>
            <p class="text-gray-400 text-sm mt-2">Contact your administrator if you need assistance.</p>
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('studentSearch');
        const studentCards = document.querySelectorAll('.student-card');
        const studentCount = document.getElementById('studentCount');
        const noResults = document.getElementById('noResults');
        const totalStudents = studentCards.length;

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;

            studentCards.forEach(card => {
                const studentName = card.dataset.student;
                const match = studentName.includes(searchTerm);

                if (searchTerm === '') {
                    card.style.display = '';
                    visibleCount++;
                } else if (match) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Update count
            if (searchTerm === '') {
                studentCount.textContent = `Total: ${totalStudents} students`;
            } else {
                studentCount.textContent = `Showing: ${visibleCount} of ${totalStudents} students`;
            }

            // Show/hide no results message
            if (visibleCount === 0 && searchTerm !== '') {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        });
    });
</script>
@endsection
