<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SynTra - Live Session</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', sans-serif; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translate(-50%, -50%) scale(0.5); }
            to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
        }
        @keyframes slideOut {
            from { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            to { opacity: 0; transform: translate(-50%, -50%) scale(0.5); }
        }

        .animate-float { animation: float 3s ease-in-out infinite; }
        .animate-bounce { animation: bounce 0.5s ease-in-out; }
        .timer-bar-transition { transition: width 1s linear; }

        .syni-center {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 200;
            animation: slideIn 0.3s ease-out;
            cursor: pointer;
        }
        .syni-center.hide { animation: slideOut 0.3s ease-out forwards; }
        .syni-normal {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 100;
            cursor: pointer;
        }
        .lock-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body.no-scroll { overflow: hidden; }
        .drag-item {
            cursor: grab;
            transition: all 0.2s ease;
        }
        .drag-item:active { cursor: grabbing; }
        .drag-item.dragging { opacity: 0.5; }
        .drag-item.drag-disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
        .drag-over {
            border-top: 2px solid #5B8DEF;
            background: #5B8DEF10;
        }
        .drag-over-disabled {
            border-top: 2px solid #CBD5E1;
            background: #F1F5F9;
        }

        @keyframes confettiFall {
            0% { opacity: 1; transform: translateY(-20px) rotate(0deg) scale(1); }
            100% { opacity: 0; transform: translateY(100px) rotate(360deg) scale(0.5); }
        }
        .confetti-piece {
            position: absolute;
            opacity: 0;
        }
        @keyframes syniDance {
            0% { transform: translateY(0px) rotate(0deg); }
            20% { transform: translateY(-10px) rotate(-8deg); }
            40% { transform: translateY(-5px) rotate(8deg); }
            60% { transform: translateY(-10px) rotate(-5deg); }
            80% { transform: translateY(-5px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .syni-dance {
            animation: syniDance 0.8s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#F0FDF4] to-[#E0F2FE] min-h-screen">

    <!-- Lock Screen Overlay -->
    <div id="lockOverlay" class="lock-overlay hidden">
        <div class="bg-white rounded-3xl p-8 text-center max-w-md w-full mx-4 shadow-2xl relative">
            <button onclick="closeLockScreen()"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition text-xl">
                <i class="fas fa-times"></i>
            </button>
            <div class="text-6xl mb-4">🔒</div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Session Locked</h2>
            <p class="text-gray-500 mb-6">Enter 4-digit passcode to exit</p>
            <div class="flex justify-center gap-3 mb-6">
                @for($i = 0; $i < 4; $i++)
                    <input type="password" maxlength="1" class="lock-digit w-14 h-14 text-center text-2xl font-bold border-2 border-gray-300 rounded-xl focus:border-[#5B8DEF] focus:outline-none" data-index="{{ $i }}">
                @endfor
            </div>
            <button onclick="checkLockCode()" class="bg-[#5B8DEF] text-white px-8 py-3 rounded-xl font-medium hover:bg-[#4A7BD6] transition">
                Unlock
            </button>
            <p id="lockError" class="text-red-500 mt-4 hidden">❌ Incorrect code. Try again!</p>
        </div>
    </div>

    <!-- Main Session Container -->
    <div class="container mx-auto px-6 py-4 max-w-7xl">

        <!-- Top Bar -->
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-r from-[#5B8DEF] to-[#7FD6C2] rounded-full flex items-center justify-center text-white text-xl">
                    <i class="fas fa-chalkboard-user"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $className }}</h1>
                    <p class="text-xs text-gray-500">Group Session</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative group">
                    <button id="soundBtn" class="p-2 rounded-full hover:bg-gray-200 transition">
                        <i id="soundIcon" class="fas fa-volume-up text-xl text-gray-600"></i>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 hidden group-hover:block z-20">
                        <div class="p-3">
                            <p class="text-xs font-medium text-gray-500 mb-2">Sound Volume</p>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="radio" name="sound" value="off" class="sound-radio"> 🔇 Off</label>
                                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="radio" name="sound" value="low" class="sound-radio"> 🔉 Low</label>
                                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="radio" name="sound" value="med" class="sound-radio" checked> 🔊 Medium</label>
                                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="radio" name="sound" value="high" class="sound-radio"> 📢 High</label>
                            </div>
                        </div>
                    </div>
                </div>

                <button id="calmMusicBtn" class="p-2 rounded-full hover:bg-gray-200 transition">
                    <i id="musicIcon" class="fas fa-music text-xl text-gray-600"></i>
                </button>

                <div class="text-gray-400">
                    <i class="fas fa-lock text-sm"></i>
                </div>

                <button onclick="showLockScreen()" class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="text-sm font-medium">Exit</span>
                </button>
            </div>
        </div>

        <!-- Timer Bar - Full Width -->
        <div class="bg-white rounded-2xl shadow-sm p-4 mb-4">
            <div class="flex justify-between text-sm text-gray-500 mb-1">
                <span>Time Remaining</span>
                <span id="timerDisplay" class="font-mono font-bold">0:00</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                <div id="timerBar" class="timer-bar-transition h-4 rounded-full bg-green-500" style="width: 100%"></div>
            </div>
        </div>

        <!-- TEACHER CONTROLS -->
        <div class="bg-white rounded-2xl shadow-sm p-3 mb-4">
            <div class="flex items-center gap-4">
                <span class="text-xs text-gray-400 font-medium">👩‍🏫 Teacher:</span>
                <div class="flex gap-2 flex-1">
                    <button onclick="togglePause()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-xl transition flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-pause"></i> Pause
                    </button>
                    <button onclick="nextActivity()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-xl transition flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-forward"></i> Next
                    </button>
                    <button onclick="repeatActivity()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-xl transition flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-rotate-right"></i> Repeat
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT COLUMN: Timeline -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-5">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-list text-[#5B8DEF]"></i>
                        Session Timeline
                        <span class="text-xs text-gray-400 ml-2">(drag to reorder)</span>
                    </h3>
                    <div id="timelineContainer" class="space-y-2"></div>

                    <div class="mt-5 pt-4 border-t border-gray-100">
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>Session Progress</span>
                            <span id="progressCount">0/0 activities</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div id="progressBar" class="bg-[#7FD6C2] h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="lg:col-span-2">
                <div id="nowCard" class="bg-gradient-to-br from-[#5B8DEF] to-[#4A7BD6] rounded-2xl shadow-lg p-8 text-white mb-4 text-center">
                    <p class="text-sm opacity-80 mb-2"><i class="fas fa-play-circle"></i> CURRENT ACTIVITY</p>
                    <div id="currentIcon" class="text-7xl mb-3">📋</div>
                    <h2 id="currentName" class="text-3xl font-bold mb-1">Loading...</h2>
                    <p id="currentProgress" class="text-sm opacity-80"></p>
                </div>

                <div id="nextCard" class="bg-gray-100 rounded-2xl shadow-lg p-5 mb-4">
                    <p class="text-sm text-gray-500 mb-2"><i class="fas fa-forward"></i> COMING UP NEXT</p>
                    <div id="nextContent" class="flex items-center gap-4">
                        <div id="nextIcon" class="text-4xl">📋</div>
                        <div>
                            <p id="nextName" class="font-semibold text-gray-800">Loading...</p>
                            <p id="nextDuration" class="text-sm text-gray-500"></p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <button onclick="completeActivity()" class="bg-green-500 hover:bg-green-600 text-white py-4 rounded-xl font-bold text-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i> DONE
                    </button>
                    <button onclick="snoozeTimer()" id="snoozeBtn" class="bg-amber-500 hover:bg-amber-600 text-white py-4 rounded-xl font-semibold transition flex items-center justify-center gap-2">
                        <i class="fas fa-hourglass-half"></i> Snooze +1 min
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Syni Mascot -->
    <div id="syniNormal" class="syni-normal animate-float">
        <div class="relative">
            <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
            <div id="syniNormalSpeech" class="absolute bottom-20 right-0 bg-white rounded-2xl shadow-lg p-2 text-xs max-w-[160px] hidden">
                <p id="syniNormalMessage" class="text-gray-700">⭐ You're doing great!</p>
            </div>
        </div>
    </div>

    <div id="syniCenter" class="syni-center hidden" style="transform: translate(-50%, -50%) scale(1);">
        <div class="text-center">
            <svg width="160" height="160" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
            <div id="syniCenterSpeech" class="mt-4 bg-white rounded-2xl shadow-xl p-4 max-w-xs mx-auto">
                <p id="syniCenterMessage" class="text-gray-800 font-medium">⏰ 2 minutes left!</p>
            </div>
        </div>
    </div>

    <script>
        // ============================================================
        // SESSION DATA
        // ============================================================
        let activities = @json($activities);
        let currentIndex = 0;
        let timerInterval = null;
        let timeRemaining = 0;
        let totalDuration = 0;
        let isPaused = false;
        let soundLevel = 'med';
        let lockCode = "{{ $lockCode }}";
        let isMusicPlaying = false;
        let calmMusicAudio = null;
        let currentActivityName = null;

        // Track remaining time by activity name
        let activityRemainingTime = {};
        let completedNames = []; // ✅ Store completed activity NAMES

        const syniNormal = document.getElementById('syniNormal');
        const syniCenter = document.getElementById('syniCenter');
        const syniCenterMessage = document.getElementById('syniCenterMessage');

        // ============================================================
        // HELPERS
        // ============================================================
        function getFirstNonCompletedIndex() {
            return activities.findIndex(a => !completedNames.includes(a.name));
        }

        function getNextNonCompletedIndex(fromIndex) {
            for (let i = fromIndex + 1; i < activities.length; i++) {
                if (!completedNames.includes(activities[i].name)) {
                    return i;
                }
            }
            return -1;
        }

        // ============================================================
        // SOUND EFFECTS
        // ============================================================
        function playSound(type) {
            if (soundLevel === 'off') return;

            let volume = 0.3;
            if (soundLevel === 'low') volume = 0.15;
            if (soundLevel === 'med') volume = 0.3;
            if (soundLevel === 'high') volume = 0.5;

            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                if (audioContext.state === 'suspended') {
                    audioContext.resume();
                }

                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                gainNode.gain.value = volume;

                switch(type) {
                    case 'chime':
                        oscillator.frequency.value = 880;
                        oscillator.type = 'sine';
                        oscillator.start();
                        gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.8);
                        break;
                    case 'bell':
                        oscillator.frequency.value = 660;
                        oscillator.type = 'sine';
                        oscillator.start();
                        gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.5);
                        break;
                    case 'ding':
                        oscillator.frequency.value = 1046.50;
                        oscillator.type = 'sine';
                        oscillator.start();
                        gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.3);
                        break;
                    case 'sparkle':
                        oscillator.frequency.value = 1318.52;
                        oscillator.type = 'sine';
                        oscillator.start();
                        gainNode.gain.exponentialRampToValueAtTime(0.00001, audioContext.currentTime + 0.2);
                        break;
                }

                setTimeout(() => audioContext.close(), 1000);
            } catch(e) {
                console.log('Audio not supported');
            }
        }

        // ============================================================
        // SYNI FUNCTIONS
        // ============================================================
        function showSyniAlert(message, duration = 4000) {
            syniCenterMessage.textContent = message;
            syniNormal.classList.add('hidden');
            syniCenter.classList.remove('hidden');
            playSound('bell');
            setTimeout(() => {
                syniCenter.classList.add('hidden');
                syniNormal.classList.remove('hidden');
            }, duration);
        }

        function showSyniMessage(message, duration = 3000) {
            const speech = document.getElementById('syniNormalSpeech');
            const msg = document.getElementById('syniNormalMessage');
            if (speech && msg) {
                msg.textContent = message;
                speech.classList.remove('hidden');
                setTimeout(() => {
                    speech.classList.add('hidden');
                }, duration);
            }
        }

        function animateSyni(event) {
            const container = document.getElementById('syniNormal');
            if (!container) return;
            if (event === 'celebrate') {
                container.classList.add('animate-bounce');
                setTimeout(() => container.classList.remove('animate-bounce'), 600);
            } else if (event === 'alert') {
                container.style.animation = 'pulse 0.5s ease-in-out 3';
                setTimeout(() => container.style.animation = '', 1500);
            } else if (event === 'urgent') {
                container.style.animation = 'pulse 0.3s ease-in-out 5';
                setTimeout(() => container.style.animation = '', 1500);
            }
        }

        // ============================================================
        // RENDER TIMELINE - FIXED
        // ============================================================
        function renderTimeline() {
            const container = document.getElementById('timelineContainer');
            if (!container) return;

            container.innerHTML = activities.map((activity, idx) => {
                const activityName = activity.name;
                const isCompleted = completedNames.includes(activityName);
                const isCurrent = idx === currentIndex && activityName === currentActivityName;
                const isPaused = activityRemainingTime[activityName] !== undefined &&
                                activityRemainingTime[activityName] !== null &&
                                !isCurrent && !isCompleted;

                let statusIcon = '';
                if (isCompleted) statusIcon = '<i class="fas fa-check-circle text-green-500"></i>';
                else if (isCurrent) statusIcon = '<i class="fas fa-play text-[#5B8DEF]"></i>';
                else if (isPaused) statusIcon = '<i class="fas fa-pause text-yellow-500"></i>';

                let bgClass = 'bg-gray-50';
                if (isCompleted) bgClass = 'bg-green-50 border-l-4 border-green-500';
                else if (isCurrent) bgClass = 'bg-[#5B8DEF]/20 border-l-4 border-[#5B8DEF]';
                else if (isPaused) bgClass = 'bg-yellow-50 border-l-4 border-yellow-500';

                const isDraggable = !isCompleted;

                return `
                    <div class="drag-item flex items-center justify-between p-3 rounded-xl ${bgClass} ${isDraggable ? '' : 'drag-disabled'}"
                        data-index="${idx}"
                        data-activity-name="${activityName}"
                        draggable="${isDraggable}"
                        style="${isCompleted ? 'cursor: default;' : ''}">
                        <div class="flex items-center gap-3 flex-1">
                            ${isDraggable ? '<i class="fas fa-grip-vertical text-gray-400 cursor-grab"></i>' : '<i class="fas fa-grip-vertical text-gray-300 cursor-not-allowed"></i>'}
                            <span class="text-2xl">${activity.icon || '📋'}</span>
                            <div class="flex-1">
                                <p class="font-medium ${isCompleted ? 'line-through text-gray-400' : 'text-gray-800'}">${activityName}</p>
                                <p class="text-xs text-gray-500">${activity.duration} min${isPaused ? ' (⏸ paused)' : ''}${isCompleted ? ' ✅ Completed' : ''}</p>
                            </div>
                        </div>
                        ${statusIcon}
                    </div>
                `;
            }).join('');

            const totalActivities = activities.length;
            const completedCount = completedNames.length;
            const progressPercent = totalActivities > 0 ? (completedCount / totalActivities) * 100 : 0;

            document.getElementById('progressBar').style.width = `${progressPercent}%`;
            document.getElementById('progressCount').innerText = `${completedCount}/${totalActivities} activities`;

            setupDragAndDrop();
        }

        // ============================================================
        // DRAG AND DROP (REORDER) - FIXED
        // ============================================================
        function setupDragAndDrop() {
            const items = document.querySelectorAll('.drag-item');
            let dragSource = null;

            items.forEach(item => {
                const isDraggable = item.getAttribute('draggable') === 'true';

                if (!isDraggable) {
                    // Skip drag events for completed items
                    return;
                }

                item.addEventListener('dragstart', function(e) {
                    dragSource = this;
                    this.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                });
                item.addEventListener('dragend', function(e) {
                    this.classList.remove('dragging');
                });
                item.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                });
                item.addEventListener('dragenter', function(e) {
                    e.preventDefault();
                    this.classList.add('drag-over');
                });
                item.addEventListener('dragleave', function(e) {
                    this.classList.remove('drag-over');
                });
                item.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');

                    if (dragSource && dragSource !== this) {
                        const fromIndex = parseInt(dragSource.dataset.index);
                        const toIndex = parseInt(this.dataset.index);

                        // ✅ Prevent dropping on completed items
                        const toActivityName = this.dataset.activityName;
                        if (completedNames.includes(toActivityName)) {
                            showSyniMessage("❌ Cannot move completed activities!", 2000);
                            return;
                        }

                        // ✅ Prevent dragging completed items
                        const fromActivityName = dragSource.dataset.activityName;
                        if (completedNames.includes(fromActivityName)) {
                            showSyniMessage("❌ Cannot move completed activities!", 2000);
                            return;
                        }

                        if (!isNaN(fromIndex) && !isNaN(toIndex) && fromIndex !== toIndex) {
                            // 1. STOP THE TIMER
                            if (timerInterval) {
                                clearInterval(timerInterval);
                                timerInterval = null;
                            }

                            // 2. SAVE REMAINING TIME OF CURRENT ACTIVITY
                            if (currentActivityName && !completedNames.includes(currentActivityName) && timeRemaining > 0) {
                                activityRemainingTime[currentActivityName] = timeRemaining;
                            }

                            // 3. GET THE CURRENT ACTIVITY NAME BEFORE MOVING
                            const currentActivityNameBeforeMove = currentActivityName;

                            // 4. MOVE THE ACTIVITY
                            const movedItem = activities[fromIndex];
                            activities.splice(fromIndex, 1);
                            activities.splice(toIndex, 0, movedItem);

                            // 5. FIND THE FIRST NON-COMPLETED ACTIVITY
                            const newCurrentIndex = getFirstNonCompletedIndex();

                            // 6. UPDATE CURRENT INDEX
                            if (newCurrentIndex !== -1) {
                                currentIndex = newCurrentIndex;
                                currentActivityName = activities[currentIndex].name;
                            }

                            // 7. RE-RENDER
                            renderTimeline();
                            updateNowAndNext();

                            // 8. LOAD THE ACTIVITY AT THE NEW POSITION
                            loadActivity();

                            showSyniMessage("📋 Schedule reordered! Current activity updated.", 2000);
                        }
                    }
                });
            });
        }

        // ============================================================
        // UPDATE NOW & NEXT
        // ============================================================
        function updateNowAndNext() {
            if (currentIndex >= activities.length || currentIndex === -1) {
                endSession();
                return;
            }

            const activity = activities[currentIndex];
            const nextIndex = getNextNonCompletedIndex(currentIndex);
            const nextActivity = nextIndex !== -1 ? activities[nextIndex] : null;

            document.getElementById('currentIcon').textContent = activity.icon || '📋';
            document.getElementById('currentName').textContent = activity.name;
            document.getElementById('currentProgress').textContent = `Activity ${currentIndex + 1} of ${activities.length}`;

            if (nextActivity) {
                document.getElementById('nextIcon').textContent = nextActivity.icon || '📋';
                document.getElementById('nextName').textContent = nextActivity.name;
                document.getElementById('nextDuration').textContent = `${nextActivity.duration} minutes`;
            } else {
                document.getElementById('nextContent').innerHTML = `
                    <div class="text-4xl">🏁</div>
                    <div>
                        <p class="font-semibold text-gray-800">Last Activity!</p>
                        <p class="text-sm text-gray-500">Almost there!</p>
                    </div>
                `;
            }

            renderTimeline();
        }

        // ============================================================
        // LOAD ACTIVITY - FIXED
        // ============================================================
        function loadActivity() {
            // ✅ Find the first non-completed activity
            currentIndex = getFirstNonCompletedIndex();

            if (currentIndex === -1 || currentIndex >= activities.length) {
                endSession();
                return;
            }

            const activity = activities[currentIndex];
            currentActivityName = activity.name;

            // Check if this activity has saved remaining time
            if (activityRemainingTime[currentActivityName] !== undefined && activityRemainingTime[currentActivityName] !== null) {
                timeRemaining = activityRemainingTime[currentActivityName];
                totalDuration = activity.duration * 60;
            } else {
                totalDuration = activity.duration * 60;
                timeRemaining = totalDuration;
            }

            isPaused = false;

            updateNowAndNext();
            startTimer();
        }

        // ============================================================
        // TIMER
        // ============================================================
        function startTimer() {
            if (timerInterval) clearInterval(timerInterval);

            timerInterval = setInterval(() => {
                if (!isPaused && timeRemaining > 0) {
                    timeRemaining--;
                    updateTimerDisplay();

                    if (timeRemaining === 120) {
                        showSyniAlert("⏰ 2 minutes left! Get ready to wrap up this activity.");
                    }
                    if (timeRemaining === 30) {
                        showSyniAlert("⚡ 30 seconds left! You're almost done. Keep going!");
                    }
                    if (timeRemaining <= 0) {
                        clearInterval(timerInterval);
                        showSyniAlert("🔔 Time's up! Please complete your activity.", 3000);
                    }
                }
            }, 1000);
        }

        function updateTimerDisplay() {
            const mins = Math.floor(timeRemaining / 60);
            const secs = timeRemaining % 60;
            document.getElementById('timerDisplay').textContent = `${mins}:${secs.toString().padStart(2, '0')}`;

            const percentage = (timeRemaining / totalDuration) * 100;
            const timerBar = document.getElementById('timerBar');
            timerBar.style.width = `${percentage}%`;

            if (percentage < 10) {
                timerBar.className = 'timer-bar-transition h-4 rounded-full bg-red-500';
            } else if (percentage < 25) {
                timerBar.className = 'timer-bar-transition h-4 rounded-full bg-yellow-500';
            } else {
                timerBar.className = 'timer-bar-transition h-4 rounded-full bg-green-500';
            }
        }

        // ============================================================
        // COMPLETE ACTIVITY
        // ============================================================
        function completeActivity() {
            if (timerInterval) clearInterval(timerInterval);
            playSound('ding');
            showSyniMessage("🎉 Great job! Activity completed!", 3000);

            // ✅ Mark current activity as completed
            if (currentActivityName && !completedNames.includes(currentActivityName)) {
                completedNames.push(currentActivityName);
            }
            delete activityRemainingTime[currentActivityName];

            // ✅ Load the next activity
            showActivityReward();
        }

        // ============================================================
        // REWARDS        // ============================================================
        function showActivityReward() {
            const currentActivity = activities[currentIndex];
            playSound('sparkle');
            animateSyni('celebrate');
            showSyniMessage("🎉 Great job, " + currentActivity.name + "!", 3000);

            const rewardHtml = `
                <div id="rewardModal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50" onclick="closeActivityReward(event)">
                    <div class="bg-white rounded-2xl p-6 max-w-sm w-full mx-4 relative" onclick="event.stopPropagation()">
                        <div id="confettiContainer" class="absolute inset-0 pointer-events-none overflow-hidden rounded-2xl">
                            <span class="confetti-piece" style="top:10%;left:10%;font-size:1.2rem;animation:confettiFall 1.5s ease-out forwards;animation-delay:0.1s;">🎊</span>
                            <span class="confetti-piece" style="top:5%;right:20%;font-size:1rem;animation:confettiFall 1.8s ease-out forwards;animation-delay:0.3s;">🎉</span>
                            <span class="confetti-piece" style="bottom:20%;left:15%;font-size:1.4rem;animation:confettiFall 2s ease-out forwards;animation-delay:0.5s;">✨</span>
                            <span class="confetti-piece" style="top:15%;right:10%;font-size:1rem;animation:confettiFall 1.6s ease-out forwards;animation-delay:0.2s;">⭐</span>
                            <span class="confetti-piece" style="bottom:10%;right:25%;font-size:1.3rem;animation:confettiFall 1.9s ease-out forwards;animation-delay:0.4s;">🌟</span>
                        </div>
                        <div class="text-center mb-2 flex justify-center">
                            <div class="inline-block syni-dance">
                                <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                        <div class="text-center mb-1"><h2 class="text-2xl font-bold text-gray-800">Great Job!</h2></div>
                        <div class="text-center mb-4"><p class="text-sm text-gray-500">Choose your reward!</p></div>
                        <div class="grid grid-cols-5 gap-2 mb-5">
                            <button onclick="selectSticker('⭐', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">⭐</button>
                            <button onclick="selectSticker('😊', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">😊</button>
                            <button onclick="selectSticker('❤️', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">❤️</button>
                            <button onclick="selectSticker('🚀', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🚀</button>
                            <button onclick="selectSticker('🦄', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🦄</button>
                            <button onclick="selectSticker('🌈', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🌈</button>
                            <button onclick="selectSticker('🎯', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🎯</button>
                            <button onclick="selectSticker('🌟', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🌟</button>
                            <button onclick="selectSticker('🐶', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🐶</button>
                            <button onclick="selectSticker('🐱', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🐱</button>
                        </div>
                        <div class="text-center">
                            <button onclick="closeActivityReward()" class="bg-[#5B8DEF] text-white px-6 py-2 rounded-xl hover:bg-[#4A7BD6] transition text-sm font-medium">Continue →</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', rewardHtml);

            setTimeout(() => {
                const confettiContainer = document.getElementById('confettiContainer');
                if (confettiContainer) confettiContainer.remove();
            }, 2500);
        }

        function selectSticker(sticker, element) {
            playSound('sparkle');
            showSyniMessage(`🎉 You earned a ${sticker} sticker!`, 2000);
            document.querySelectorAll('.grid-cols-5 button').forEach(btn => {
                btn.classList.remove('ring-2', 'ring-[#FFD166]', 'bg-[#FFD166]/20', 'rounded-lg');
            });
            if (element) {
                element.classList.add('ring-2', 'ring-[#FFD166]', 'bg-[#FFD166]/20', 'rounded-lg');
            }
        }

        function closeActivityReward(event) {
            if (event && event.target !== event.currentTarget) return;
            const rewardModal = document.getElementById('rewardModal');
            if (rewardModal) rewardModal.remove();

            // ✅ Load the next activity
            loadActivity();
        }

        // ============================================================
        // OTHER CONTROLS
        // ============================================================
        function snoozeTimer() {
            timeRemaining += 60;
            updateTimerDisplay();
            showSyniMessage("⏰ +1 minute added!", 2000);
            playSound('chime');
        }

        function togglePause() {
            isPaused = !isPaused;
            showSyniMessage(isPaused ? "⏸ Session paused" : "▶ Session resumed", 2000);
        }

        function nextActivity() {
            if (timerInterval) clearInterval(timerInterval);

            // Save remaining time of current activity before moving away
            if (currentActivityName && !completedNames.includes(currentActivityName) && timeRemaining > 0) {
                activityRemainingTime[currentActivityName] = timeRemaining;
            }

            // ✅ Move to next non-completed activity
            loadActivity();
        }

        function repeatActivity() {
            const activity = activities[currentIndex];
            totalDuration = activity.duration * 60;
            timeRemaining = totalDuration;
            delete activityRemainingTime[currentActivityName];
            updateTimerDisplay();
            showSyniMessage("🔄 Repeating current activity", 2000);
        }

        function endSession() {
            if (timerInterval) clearInterval(timerInterval);
            if (calmMusicAudio) {
                calmMusicAudio.pause();
                calmMusicAudio = null;
            }
            const studentId = {{ $student->id }};
            showFinalCelebration(studentId);
        }

        function showFinalCelebration(studentId) {
            playSound('sparkle');
            playSound('ding');
            animateSyni('celebrate');
            showSyniMessage("🎉 Amazing work! You did it!", 4000);

            document.body.innerHTML = `
                <div class="fixed inset-0 bg-gradient-to-br from-[#F0FDF4] to-[#E0F2FE] flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-8 shadow-2xl max-w-md w-full mx-4 relative">
                        <div id="finalConfetti" class="absolute inset-0 pointer-events-none overflow-hidden rounded-2xl">
                            <span class="confetti-piece" style="top:5%;left:10%;font-size:1.5rem;animation:confettiFall 1.8s ease-out forwards;animation-delay:0.1s;">🎊</span>
                            <span class="confetti-piece" style="top:8%;right:15%;font-size:1.3rem;animation:confettiFall 2s ease-out forwards;animation-delay:0.3s;">🎉</span>
                            <span class="confetti-piece" style="bottom:15%;left:8%;font-size:1.6rem;animation:confettiFall 2.2s ease-out forwards;animation-delay:0.5s;">✨</span>
                            <span class="confetti-piece" style="top:12%;right:8%;font-size:1.2rem;animation:confettiFall 1.6s ease-out forwards;animation-delay:0.2s;">⭐</span>
                            <span class="confetti-piece" style="bottom:20%;right:20%;font-size:1.4rem;animation:confettiFall 2.1s ease-out forwards;animation-delay:0.4s;">🌟</span>
                            <span class="confetti-piece" style="top:20%;left:25%;font-size:1rem;animation:confettiFall 1.9s ease-out forwards;animation-delay:0.6s;">🎊</span>
                            <span class="confetti-piece" style="bottom:10%;left:30%;font-size:1.3rem;animation:confettiFall 2.3s ease-out forwards;animation-delay:0.7s;">🎉</span>
                        </div>
                        <div class="text-center mb-2 flex justify-center">
                            <div class="inline-block syni-dance">
                                <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                        <div class="text-center mb-1"><h2 class="text-2xl font-bold text-gray-800">🎉 All Done! 🎉</h2></div>
                        <div class="text-center mb-4">
                            <p class="text-sm text-gray-600">Great job completing all activities!</p>
                            <p class="text-sm text-gray-500 mt-1">Choose your special reward sticker!</p>
                        </div>
                        <div class="grid grid-cols-5 gap-2 mb-5">
                            <button onclick="claimFinalReward('⭐', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">⭐</button>
                            <button onclick="claimFinalReward('😊', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">😊</button>
                            <button onclick="claimFinalReward('❤️', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">❤️</button>
                            <button onclick="claimFinalReward('🚀', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🚀</button>
                            <button onclick="claimFinalReward('🦄', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🦄</button>
                            <button onclick="claimFinalReward('🌈', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🌈</button>
                            <button onclick="claimFinalReward('🎯', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🎯</button>
                            <button onclick="claimFinalReward('🌟', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🌟</button>
                            <button onclick="claimFinalReward('🐶', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🐶</button>
                            <button onclick="claimFinalReward('🐱', this)" class="text-3xl p-2 rounded-lg hover:bg-[#5B8DEF]/10 transition">🐱</button>
                        </div>
                        <div class="text-center">
                            <button onclick="goToPostSession(${studentId})"
                                    class="bg-[#5B8DEF] text-white px-6 py-2.5 rounded-xl hover:bg-[#4A7BD6] transition text-sm font-medium flex items-center justify-center gap-2 mx-auto">
                                <i class="fas fa-clipboard-check"></i> Continue to Evaluation
                            </button>
                        </div>
                    </div>
                </div>
            `;

            setTimeout(() => {
                const confetti = document.getElementById('finalConfetti');
                if (confetti) confetti.remove();
            }, 3000);
        }

        function claimFinalReward(sticker, element) {
            playSound('sparkle');
            showSyniMessage(`🎉 You earned a ${sticker} sticker!`, 3000);
            document.querySelectorAll('.grid-cols-5 button').forEach(btn => {
                btn.classList.remove('ring-2', 'ring-[#FFD166]', 'bg-[#FFD166]/20', 'rounded-lg');
            });
            if (element) {
                element.classList.add('ring-2', 'ring-[#FFD166]', 'bg-[#FFD166]/20', 'rounded-lg');
            }
        }

        function goToPostSession(studentId) {
            if (!studentId) { console.error('No student ID provided'); return; }
            window.location.href = `/session/post/${studentId}`;
        }

        function showLockScreen() {
            document.getElementById('lockOverlay').classList.remove('hidden');
            document.body.classList.add('no-scroll');
            document.querySelectorAll('.lock-digit')[0]?.focus();
        }

        function closeLockScreen() {
            document.getElementById('lockOverlay').classList.add('hidden');
            document.body.classList.remove('no-scroll');

            document.querySelectorAll('.lock-digit').forEach(input => {
                input.value = '';
            });

            document.getElementById('lockError').classList.add('hidden');
        }

        function checkLockCode() {
            let digits = [];
            document.querySelectorAll('.lock-digit').forEach(input => { digits.push(input.value); });
            const enteredCode = digits.join('');
            if (enteredCode === lockCode.toString()) {
                document.getElementById('lockOverlay').classList.add('hidden');
                document.body.classList.remove('no-scroll');
                window.location.href = '/dashboard';
            } else {
                document.getElementById('lockError').classList.remove('hidden');
                document.querySelectorAll('.lock-digit').forEach(input => { input.value = ''; });
                document.querySelectorAll('.lock-digit')[0]?.focus();
            }
        }

        // ============================================================
        // SOUND SYSTEM
        // ============================================================

        function playCalmMusic() {
            try {
                const audio = new Audio('/audio/calm-music.mp3');
                audio.loop = true;

                let volume = 0.5;
                if (soundLevel === 'off') volume = 0;
                else if (soundLevel === 'low') volume = 0.3;
                else if (soundLevel === 'med') volume = 0.5;
                else if (soundLevel === 'high') volume = 0.8;
                audio.volume = volume;

                audio.play();
                calmMusicAudio = audio;

                document.getElementById('musicIcon').className = 'fas fa-music text-xl text-[#5B8DEF]';
                showSyniMessage("🎵 Playing calm background music", 3000);
                return true;
            } catch(e) {
                console.log('Audio file not found');
                return false;
            }
        }

        function toggleCalmMusic() {
            if (isMusicPlaying) {
                if (calmMusicAudio) {
                    calmMusicAudio.pause();
                    calmMusicAudio = null;
                }
                document.getElementById('musicIcon').className = 'fas fa-music text-xl text-gray-600';
                showSyniMessage("🎵 Calm music stopped", 2000);
                isMusicPlaying = false;
            } else {
                const success = playCalmMusic();
                isMusicPlaying = true;
            }
        }

        function updateMusicVolume() {
            if (calmMusicAudio && calmMusicAudio.volume !== undefined) {
                let volume = 0.5;
                if (soundLevel === 'off') volume = 0;
                else if (soundLevel === 'low') volume = 0.3;
                else if (soundLevel === 'med') volume = 0.5;
                else if (soundLevel === 'high') volume = 0.8;
                calmMusicAudio.volume = volume;
            }
        }

        document.querySelectorAll('.sound-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                soundLevel = this.value;
                const icon = document.getElementById('soundIcon');
                if (soundLevel === 'off') {
                    icon.className = 'fas fa-volume-mute text-xl text-gray-600';
                } else if (soundLevel === 'low') {
                    icon.className = 'fas fa-volume-down text-xl text-gray-600';
                } else {
                    icon.className = 'fas fa-volume-up text-xl text-gray-600';
                }
                updateMusicVolume();
            });
        });

        document.getElementById('calmMusicBtn')?.addEventListener('click', toggleCalmMusic);

        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('lock-digit')) {
                const index = parseInt(e.target.dataset.index);
                const next = document.querySelector(`.lock-digit[data-index="${index + 1}"]`);
                if (e.target.value && next) next.focus();
            }
        });

        setInterval(() => {
            const messages = ["✨ You're doing great!", "⭐ Keep going!", "🎯 Almost there!", "😊 I believe in you!", "📋 Need help? Ask your teacher!", "🌟 You're making progress!"];
            showSyniMessage(messages[Math.floor(Math.random() * messages.length)], 3000);
        }, 45000);

        // Resume audio context on any user interaction
        document.addEventListener('click', function() {
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                if (audioContext.state === 'suspended') {
                    audioContext.resume();
                }
            } catch(e) {}
        }, { once: false });

        // ============================================================
        // START THE SESSION
        // ============================================================
        loadActivity();
    </script>
</body>
</html>
