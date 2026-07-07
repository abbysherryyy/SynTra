@extends('layouts.admin')

@section('title', 'System Reports')

@section('content')
<style>
    .stat-card { transition: all 0.3s ease; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .rating-bar { transition: width 0.8s ease; }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800">📊 System Reports</h2>
        <p class="text-gray-500">Overview of system-wide statistics and performance</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalSessions ?? 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-2xl text-purple-600">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Active Teachers</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($activeTeachers ?? 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#5B8DEF]/10 rounded-full flex items-center justify-center text-2xl text-[#5B8DEF]">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Students</p>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalStudents ?? 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-[#7FD6C2]/20 rounded-full flex items-center justify-center text-2xl text-[#7FD6C2]">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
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

    <!-- Two Columns: Weekly Chart + Rating Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Weekly Sessions -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-calendar-week text-[#5B8DEF]"></i>
                Weekly Sessions (Last 8 Weeks)
            </h3>
            <div class="flex items-end gap-2 h-48">
                @php
                    $maxCount = max(array_column($weeklyData ?? [], 'count')) > 0 ? max(array_column($weeklyData ?? [], 'count')) : 1;
                @endphp
                @foreach($weeklyData ?? [] as $week)
                    @php
                        $height = max(($week['count'] / $maxCount) * 140, 8);
                        $isHighest = $week['count'] == max(array_column($weeklyData ?? [], 'count'));
                    @endphp
                    <div class="flex-1 flex flex-col items-center">
                        <div class="text-sm font-bold text-gray-700">{{ $week['count'] }}</div>
                        <div class="w-full max-w-[32px] rounded-t-lg transition-all {{ $isHighest ? 'bg-[#5B8DEF]' : 'bg-[#5B8DEF]/60' }}" style="height: {{ $height }}px;"></div>
                        <div class="text-xs text-gray-400 mt-2 text-center">{{ $week['label'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 text-sm text-gray-500 text-center">
                Total: {{ array_sum(array_column($weeklyData ?? [], 'count')) }} sessions
            </div>
        </div>

        <!-- Rating Distribution -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-star text-[#FFD166]"></i>
                Rating Distribution
            </h3>
            <div class="space-y-3">
                @for($i = 5; $i >= 1; $i--)
                    @php
                        $count = $ratingDistribution[$i] ?? 0;
                        $total = array_sum($ratingDistribution ?? []);
                        $percentage = $total > 0 ? round(($count / $total) * 100) : 0;
                        $barColor = $i >= 4 ? '#7FD6C2' : ($i >= 3 ? '#FFD166' : '#EF4444');
                    @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-20 text-sm text-gray-600">
                            {{ $i }} <i class="fas fa-star text-[#FFD166]"></i>
                        </div>
                        <div class="flex-1 bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="rating-bar h-3 rounded-full" style="width: {{ $percentage }}%; background-color: {{ $barColor }};"></div>
                        </div>
                        <div class="w-12 text-sm font-medium text-gray-700">{{ $count }}</div>
                    </div>
                @endfor
            </div>
            <div class="mt-4 text-sm text-gray-500 text-center">
                Total: {{ array_sum($ratingDistribution ?? []) }} ratings
            </div>
        </div>
    </div>

    <!-- Two Columns: Top Teachers + Quick Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Teachers -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-trophy text-[#FFD166]"></i>
                Top Teachers
            </h3>
            <div class="space-y-3">
                @forelse($topTeachers ?? [] as $index => $teacher)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-bold text-gray-400 w-6">{{ $index + 1 }}</span>
                        <div>
                            <p class="font-medium text-gray-800">{{ $teacher->name }}</p>
                            <p class="text-xs text-gray-500">{{ $teacher->students_count ?? 0 }} students</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">{{ $teacher->progress_count ?? 0 }}</p>
                        <p class="text-xs text-gray-500">sessions</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-center py-4">No teacher data available</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bolt text-[#5B8DEF]"></i>
                Quick Stats
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">Sessions This Month</p>
                    <div class="flex items-center gap-2">
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($sessionsThisMonth ?? 0) }}</p>
                        @if(isset($sessionsGrowth) && $sessionsGrowth > 0)
                            <span class="text-sm text-green-600 font-medium">↑ {{ $sessionsGrowth }}% from last month</span>
                        @elseif(isset($sessionsGrowth) && $sessionsGrowth < 0)
                            <span class="text-sm text-red-600 font-medium">↓ {{ abs($sessionsGrowth) }}% from last month</span>
                        @else
                            <span class="text-sm text-gray-400">No change</span>
                        @endif
                    </div>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">New Students This Month</p>
                    <div class="flex items-center gap-2">
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($newStudentsThisMonth ?? 0) }}</p>
                        @if(isset($studentsGrowth) && $studentsGrowth > 0)
                            <span class="text-sm text-green-600 font-medium">↑ {{ $studentsGrowth }}% from last month</span>
                        @elseif(isset($studentsGrowth) && $studentsGrowth < 0)
                            <span class="text-sm text-red-600 font-medium">↓ {{ abs($studentsGrowth) }}% from last month</span>
                        @else
                            <span class="text-sm text-gray-400">No change</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Generation Section -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-file-pdf text-[#5B8DEF]"></i>
            Generate Student Progress Report
        </h3>
        <form method="POST" action="{{ route('admin.reports.generate') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Student *</label>
                    <select name="student_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="">-- Select Student --</option>
                        @foreach($students ?? [] as $student)
                            <option value="{{ $student->id }}">
                                {{ $student->student_code }} ({{ $student->teacher->name ?? 'Unassigned' }})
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

    <!-- Export Full Report -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 mt-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-file-pdf text-[#7FD6C2]"></i>
            Export Full System Report
        </h3>
        <p class="text-sm text-gray-500 mb-4">Generate a complete system overview report with all teachers, students, parents, and session data.</p>
        <form method="POST" action="{{ route('admin.reports.full') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" name="from_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" name="to_date" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
            </div>
            <button type="submit" class="bg-[#7FD6C2] hover:bg-[#6BC5B0] text-white px-6 py-2.5 rounded-xl transition flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Export Full Report
            </button>
        </form>
    </div>
</div>
@endsection
