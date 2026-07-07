@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👋 Welcome back, {{ Auth::user()->name }}!</h2>
            <p class="text-gray-500">Here's an overview of your SynTra system</p>
        </div>
        <!-- ✅ Pending Requests Badge -->
        @if(isset($pendingRequests) && $pendingRequests > 0)
            <a href="{{ route('admin.request-access.index') }}"
               class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl transition flex items-center gap-2 border border-red-200">
                <i class="fas fa-bell"></i>
                <span class="font-medium">{{ $pendingRequests }} Pending Request{{ $pendingRequests > 1 ? 's' : '' }}</span>
                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $pendingRequests }}</span>
            </a>
        @else
            <a href="{{ route('admin.request-access.index') }}"
               class="text-gray-400 hover:text-gray-600 px-4 py-2 rounded-xl transition flex items-center gap-2">
                <i class="fas fa-bell"></i>
                <span class="font-medium">No pending requests</span>
            </a>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Teachers</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalTeachers ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#5B8DEF]/10 rounded-full flex items-center justify-center text-2xl text-[#5B8DEF]">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Students</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalStudents ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#7FD6C2]/20 rounded-full flex items-center justify-center text-2xl text-[#7FD6C2]">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Parents</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalParents ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-[#FFD166]/20 rounded-full flex items-center justify-center text-2xl text-[#FFD166]">
                    <i class="fas fa-user-friends"></i>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSessions ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-2xl text-purple-600">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <!-- ✅ Pending Requests Card -->
        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending Requests</p>
                    <p class="text-3xl font-bold {{ isset($pendingRequests) && $pendingRequests > 0 ? 'text-red-500' : 'text-gray-400' }}">
                        {{ $pendingRequests ?? 0 }}
                    </p>
                </div>
                <div class="w-12 h-12 {{ isset($pendingRequests) && $pendingRequests > 0 ? 'bg-red-50' : 'bg-gray-50' }} rounded-full flex items-center justify-center text-2xl {{ isset($pendingRequests) && $pendingRequests > 0 ? 'text-red-500' : 'text-gray-400' }}">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            @if(isset($pendingRequests) && $pendingRequests > 0)
                <a href="{{ route('admin.request-access.index') }}" class="text-sm text-[#5B8DEF] hover:underline mt-2 inline-block">
                    View requests →
                </a>
            @endif
        </div>
    </div>

    <!-- Sessions Per Week Chart -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-calendar-week text-[#5B8DEF]"></i>
                Sessions Per Week
            </h3>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-gray-500">Total: <span class="font-bold text-gray-800">{{ $totalWeeklySessions ?? 0 }}</span></span>
                <span class="text-gray-500">Avg: <span class="font-bold text-gray-800">{{ $avgWeeklySessions ?? 0 }}</span></span>
                @if(isset($growth) && $growth > 0)
                    <span class="text-green-600 font-medium">↑ {{ $growth }}% from last month</span>
                @elseif(isset($growth) && $growth < 0)
                    <span class="text-red-600 font-medium">↓ {{ abs($growth) }}% from last month</span>
                @else
                    <span class="text-gray-400">No change</span>
                @endif
            </div>
        </div>

        <div class="flex items-end gap-6 h-48">
            @if(isset($weeklyCounts) && count($weeklyCounts) > 0)
                @php $max = max($weeklyCounts) > 0 ? max($weeklyCounts) : 1; @endphp
                @foreach($weeklyCounts as $index => $count)
                    @php $height = max(($count / $max) * 140, 8); @endphp
                    <div class="flex-1 flex flex-col items-center">
                        <div class="text-sm font-bold text-gray-700">{{ $count }}</div>
                        <div class="w-10 bg-[#5B8DEF] rounded-t-lg transition-all" style="height: {{ $height }}px;"></div>
                        <div class="text-xs text-gray-400 mt-2">{{ $weeklyLabels[$index] ?? 'Week ' . ($index + 1) }}</div>
                    </div>
                @endforeach
            @else
                <div class="w-full text-center text-gray-400 py-8">No session data available</div>
            @endif
        </div>
    </div>
</div>
@endsection
