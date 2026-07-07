<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SynTra - @yield('title')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Poppins', sans-serif;
        }

        /* Custom animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .animate-wave {
            animation: wave 2s ease-in-out infinite;
            transform-origin: bottom center;
        }
        .animate-bounce-slow {
            animation: bounce 1s ease-in-out;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Notification / Toast */
        #notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            padding: 16px 24px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            font-size: 0.95rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            transform: translateX(120%);
            transition: transform 0.4s ease;
            max-width: 400px;
        }
        #notification.show {
            transform: translateX(0);
        }
        #notification.success {
            background: #10B981;
        }
        #notification.error {
            background: #EF4444;
        }
        #notification.info {
            background: #5B8DEF;
        }
        #notification.warning {
            background: #F59E0B;
        }
        #notification.hidden {
            display: none;
        }

        /* Mobile Sidebar Styles */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        .sidebar-overlay.active {
            display: block;
        }

        .teacher-sidebar {
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        @media (max-width: 768px) {
            .teacher-sidebar {
                transform: translateX(-100%);
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 280px;
                overflow-y: auto;
                box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            }
            .teacher-sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .mobile-menu-toggle {
                display: flex !important;
            }
            .desktop-logo {
                display: none !important;
            }
        }

        @media (min-width: 769px) {
            .mobile-menu-toggle {
                display: none !important;
            }
            .mobile-logo {
                display: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F8FAFC]">

    <!-- Sidebar Overlay (for mobile) -->
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="teacher-sidebar w-72 flex flex-col shadow-xl flex-shrink-0"
               style="background: linear-gradient(180deg, #FFFFFF 0%, #DBEAFE 8%, #5B8DEF 25%, #4A7BD6 100%);">

            <!-- Logo Area -->
            <div class="p-6 border-b border-gray-200/30 flex items-center justify-between">
                <div class="flex items-center justify-center w-full">
                    <img src="{{ asset('images/LOGOSYNTRA.png') }}" alt="SynTra Logo" class="h-16 w-auto">
                </div>
                <!-- Close button for mobile -->
                <button onclick="closeSidebar()" class="lg:hidden text-gray-600 hover:text-gray-800 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-3 mx-3 rounded-xl hover:bg-white/20 transition-all text-white {{ request()->routeIs('dashboard') ? 'bg-white/30' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('teacher.reports') }}" class="flex items-center gap-3 px-6 py-3 mx-3 rounded-xl hover:bg-white/20 transition-all text-white {{ request()->routeIs('teacher.reports') ? 'bg-white/30' : '' }}">
                    <i class="fas fa-file-pdf w-5"></i>
                    <span class="font-medium">Reports</span>
                </a>
                <a href="{{ route('teacher.parent-portal') }}" class="flex items-center gap-3 px-6 py-3 mx-3 rounded-xl hover:bg-white/20 transition-all text-white {{ request()->routeIs('teacher.parent-portal') ? 'bg-white/30' : '' }}">
                    <i class="fas fa-user-friends w-5"></i>
                    <span class="font-medium">Parent Portal</span>
                </a>
                <a href="{{ route('teacher.settings') }}" class="flex items-center gap-3 px-6 py-3 mx-3 rounded-xl hover:bg-white/20 transition-all text-white {{ request()->routeIs('teacher.settings') ? 'bg-white/30' : '' }}">
                    <i class="fas fa-gear w-5"></i>
                    <span class="font-medium">Settings</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-6 border-t border-white/20">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl hover:bg-white/20 transition-all text-white">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto main-content">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-100 sticky top-0 z-10">
                <div class="px-4 sm:px-8 py-4 flex justify-between items-center">
                    <!-- Mobile Menu Toggle + Logo -->
                    <div class="flex items-center gap-3">
                        <button onclick="toggleSidebar()" class="mobile-menu-toggle p-2 rounded-lg hover:bg-gray-100 transition text-gray-600 text-xl">
                            <i class="fas fa-bars"></i>
                        </button>
                        <!-- Mobile logo -->
                        <div class="mobile-logo flex items-center">
                            <img src="{{ asset('images/LOGOSYNTRA.png') }}" alt="SynTra" class="h-8 w-auto">
                        </div>
                        <!-- Desktop page title -->
                        <div class="desktop-logo">
                            <h2 class="text-xl font-semibold text-gray-800">@yield('page_title')</h2>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center gap-4">
                        <!-- Sound Sensitivity Control -->
                        <div class="relative group">
                            <button id="soundBtn" class="p-2 rounded-full hover:bg-gray-100 transition">
                                <i class="fas fa-volume-up text-xl text-gray-600"></i>
                            </button>
                        </div>

                        <!-- Lock System Quick Access -->
                        <button id="quickLockBtn" class="p-2 rounded-full hover:bg-gray-100 transition">
                            <i class="fas fa-lock text-xl text-gray-600"></i>
                        </button>

                        <!-- User -->
                        <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#5B8DEF] to-[#7FD6C2] flex items-center justify-center text-white font-bold text-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="text-sm hidden sm:block">
                                <p class="font-medium text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-4 sm:p-8">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Syni Mascot -->
    <div id="syniContainer" class="fixed bottom-6 right-6 z-50 cursor-pointer">
        <div class="relative animate-float">
            <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="50" cy="85" rx="30" ry="6" fill="#00000015"/>
                <path d="M25,55 Q20,38 38,32 Q42,15 65,20 Q82,15 88,32 Q98,38 92,55 Q98,68 88,73 Q82,85 65,80 Q42,85 38,73 Q20,68 25,55Z" fill="white" stroke="#E2E8F0" stroke-width="1.5"/>
                <polygon points="50,8 54,17 62,18 56,23 58,32 50,28 42,32 44,23 38,18 46,17" fill="#FFD166"/>
                <circle cx="50" cy="52" r="12" fill="#5B8DEF"/>
                <circle cx="50" cy="52" r="9" fill="white"/>
                <line x1="50" y1="52" x2="50" y2="46" stroke="#5B8DEF" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="50" y1="52" x2="54.5" y2="55.5" stroke="#5B8DEF" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="50" cy="52" r="2" fill="#5B8DEF"/>
                <circle cx="37" cy="43" r="5" fill="#1E293B"/>
                <circle cx="63" cy="43" r="5" fill="#1E293B"/>
                <circle cx="39" cy="41" r="2" fill="white"/>
                <circle cx="65" cy="41" r="2" fill="white"/>
                <path d="M42,58 Q50,66 58,58" stroke="#1E293B" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <ellipse cx="30" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.5"/>
                <ellipse cx="70" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.5"/>
                <path d="M85,55 Q94,48 90,42" stroke="#94A3B8" stroke-width="3" fill="none" stroke-linecap="round"/>
            </svg>

            <!-- Speech bubble -->
            <div id="syniSpeech" class="absolute bottom-24 right-0 bg-white rounded-2xl shadow-lg p-3 text-sm max-w-[220px] hidden">
                <p id="syniMessage" class="text-gray-700">👋 Hello! Ready to help!</p>
                <div class="absolute -bottom-2 right-5 w-4 h-4 bg-white transform rotate-45"></div>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="hidden">
        <span id="notificationMessage"></span>
    </div>

    <script>
        // ============================================================
        // SIDEBAR TOGGLE FOR MOBILE
        // ============================================================
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });

        // ============================================================
        // NOTIFICATION SYSTEM
        // ============================================================
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageEl = document.getElementById('notificationMessage');

            if (!notification) return;

            notification.classList.remove('success', 'error', 'info', 'warning', 'hidden', 'show');

            messageEl.textContent = message;
            notification.classList.add(type);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            clearTimeout(window.notificationTimeout);
            window.notificationTimeout = setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.classList.add('hidden');
                }, 400);
            }, 4000);
        }

        document.getElementById('notification')?.addEventListener('click', function() {
            this.classList.remove('show');
            setTimeout(() => {
                this.classList.add('hidden');
            }, 400);
        });

        // ============================================================
        // SYNI MESSAGES
        // ============================================================
        const syniMessages = {
            welcome: ["👋 Welcome back!", "☁️ Ready to help!", "⭐ Let's have a great day!"],
            tip: ["💡 Click Schedule to start!", "📅 Need help building schedules?", "🎯 Remember to track progress!", "👪 Parents can view reports too!"],
            encouragement: ["🎉 You're doing great!", "🌟 Keep up the good work!", "😊 I'm here if you need me!"],
            empty: ["📝 Add your first student to get started!", "✨ Create a schedule for each student!"]
        };

        const syniSpeech = document.getElementById('syniSpeech');
        const syniMessage = document.getElementById('syniMessage');

        function showSyniMessage(message, duration = 4000) {
            syniMessage.textContent = message;
            syniSpeech.classList.remove('hidden');
            setTimeout(() => {
                syniSpeech.classList.add('hidden');
            }, duration);
        }

        function getRandomMessage(category) {
            const messages = syniMessages[category];
            return messages[Math.floor(Math.random() * messages.length)];
        }

        setTimeout(() => {
            showSyniMessage(getRandomMessage('welcome'), 4000);
        }, 1000);

        setInterval(() => {
            showSyniMessage(getRandomMessage('tip'), 5000);
        }, 45000);

        setInterval(() => {
            showSyniMessage(getRandomMessage('encouragement'), 4000);
        }, 120000);

        const studentCount = {{ $totalStudents ?? 0 }};
        if (studentCount === 0) {
            setTimeout(() => {
                showSyniMessage(getRandomMessage('empty'), 6000);
            }, 3000);
        }

        const syniContainer = document.getElementById('syniContainer');
        syniContainer.addEventListener('click', function() {
            const randomMsg = getRandomMessage('encouragement');
            showSyniMessage(randomMsg, 3000);
        });

        document.getElementById('quickLockBtn')?.addEventListener('click', function() {
            showSyniMessage("🔒 Quick lock would lock current session. Ask your teacher for the code!", 4000);
        });

        document.querySelectorAll('input[name="sound"]').forEach(radio => {
            radio.addEventListener('change', function() {
                showSyniMessage(`🔊 Volume set to ${this.value.toUpperCase()}`, 2500);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
