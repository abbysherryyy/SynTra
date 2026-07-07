@extends('layouts.app-full')

@section('title', 'Ready to Start')

@section('page_title', 'Ready to Start')

@section('content')
<style>
    .activity-grid-card {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 12px 8px;
        text-align: center;
        min-width: 80px;
        transition: all 0.2s ease;
    }
    .activity-grid-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .activity-grid-card .icon {
        font-size: 2rem;
        display: block;
        margin-bottom: 4px;
    }
    .activity-grid-card .name {
        font-size: 0.7rem;
        font-weight: 600;
        color: #1E293B;
        display: block;
        line-height: 1.2;
    }
    .activity-grid-card .duration {
        font-size: 0.6rem;
        color: #94A3B8;
        display: block;
        margin-top: 2px;
    }
    .syni-large {
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-6px); }
    }
    .btn-start {
        background: #5B8DEF;
        color: white;
        padding: 10px 32px;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 14px rgba(91, 141, 239, 0.3);
    }
    .btn-start:hover {
        background: #4A7BD6;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(91, 141, 239, 0.35);
    }
    .btn-back {
        background: transparent;
        color: #5B8DEF;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1px solid #E2E8F0;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-back:hover {
        background: #F1F5F9;
        border-color: #CBD5E1;
    }
</style>

<div class="flex items-center justify-center min-h-[70vh]">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-lg w-full">

        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('progress', $student) }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Progress
            </a>
        </div>

        <!-- Syni at top center -->
        <div class="text-center mb-4">
            <div class="syni-large inline-block">
                <svg width="60" height="60" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="50" cy="85" rx="25" ry="5" fill="#00000015"/>
                    <path d="M25,55 Q20,38 38,32 Q42,15 65,20 Q82,15 88,32 Q98,38 92,55 Q98,68 88,73 Q82,85 65,80 Q42,85 38,73 Q20,68 25,55Z" fill="white" stroke="#E2E8F0" stroke-width="1.5"/>
                    <polygon points="50,8 54,17 62,18 56,23 58,32 50,28 42,32 44,23 38,18 46,17" fill="#FFD166"/>
                    <circle cx="50" cy="52" r="12" fill="#5B8DEF"/>
                    <circle cx="50" cy="52" r="9" fill="white"/>
                    <line x1="50" y1="52" x2="50" y2="46" stroke="#5B8DEF" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="50" y1="52" x2="54.5" y2="55.5" stroke="#5B8DEF" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="37" cy="43" r="5" fill="#1E293B"/>
                    <circle cx="63" cy="43" r="5" fill="#1E293B"/>
                    <circle cx="39" cy="41" r="2" fill="white"/>
                    <circle cx="65" cy="41" r="2" fill="white"/>
                    <path d="M42,58 Q50,66 58,58" stroke="#1E293B" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    <ellipse cx="30" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.5"/>
                    <ellipse cx="70" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.5"/>
                </svg>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center mb-1">
            <h1 class="text-xl font-bold text-gray-800">Ready to start our session!</h1>
        </div>

        <!-- Student Name -->
        <div class="text-center mb-1">
            <p class="text-md font-semibold text-[#5B8DEF]">{{ $className }}</p>
        </div>

        <!-- Subtitle -->
        <div class="text-center mb-5">
            <p class="text-xs text-gray-500">Today's schedule is all set.</p>
            <p class="text-xs text-gray-400">Click Start Session when ready!</p>
        </div>

        <!-- Activity Grid -->
        <div class="grid grid-cols-4 gap-2 mb-5">
            <?php foreach($activities as $activity): ?>
            <div class="activity-grid-card">
                <span class="icon"><?php echo $activity->icon; ?></span>
                <span class="name"><?php echo $activity->name; ?></span>
                <span class="duration"><?php echo $activity->duration; ?>m</span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary -->
        <?php
            $totalMinutes = $activities->sum('duration');
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            $totalDisplay = '';
            if ($hours > 0) {
                $totalDisplay = $hours . 'h ';
            }
            if ($minutes > 0 || $hours == 0) {
                $totalDisplay .= $minutes . 'm';
            }
        ?>
        <div class="text-center text-xs text-gray-400 mb-5">
            Total: <?php echo $totalDisplay; ?> • <?php echo $activities->count(); ?> activities
        </div>

        <!-- Start Button -->
        <div class="text-center">
            <a href="{{ route('session.start', $student) }}" class="btn-start">
                <i class="fas fa-play"></i> Start Session
            </a>
        </div>

    </div>
</div>
@endsection
