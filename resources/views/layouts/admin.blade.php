<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SynTra - @yield('title')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/syni-favicon.svg') }}">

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

        /* Sidebar styles */
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Stat card hover */
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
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

        .admin-sidebar {
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 280px;
                overflow-y: auto;
                box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .mobile-menu-toggle {
                display: flex !important;
            }
            .desktop-title {
                display: none !important;
            }
            .mobile-logo {
                display: flex !important;
            }
        }

        @media (min-width: 769px) {
            .mobile-menu-toggle {
                display: none !important;
            }
            .mobile-logo {
                display: none !important;
            }
            .desktop-title {
                display: block !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8FAFC]">

    <!--  Sidebar Overlay (for mobile) -->
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="flex h-screen">
        <!-- Sidebar with Gradient -->
        <aside id="sidebar" class="admin-sidebar w-72 flex flex-col shadow-xl flex-shrink-0"
               style="background: linear-gradient(180deg, #FFFFFF 0%, #DBEAFE 8%, #5B8DEF 25%, #4A7BD6 100%);">

            <!-- Logo Area - White gradient section -->
            <div class="p-6 border-b border-gray-200/30 flex items-center justify-between">
                <div class="flex items-center justify-center w-full">
                    <img src="{{ asset('images/LOGOSYNTRA.png') }}" alt="SynTra Logo" class="h-20 w-auto">
                </div>
                <!-- Close button for mobile -->
                <button onclick="closeSidebar()" class="lg:hidden text-gray-600 hover:text-gray-800 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Navigation - Blue section -->
            <nav class="flex-1 py-6 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-6 py-3 mx-3 rounded-xl transition-all text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- User Management Section -->
                <div class="px-3 mt-4">
                    <div class="flex items-center gap-3 px-3 py-2 text-white/70 text-xs font-medium uppercase tracking-wider">
                        <i class="fas fa-users w-4"></i>
                        <span>User Management</span>
                    </div>
                    <div class="ml-4 space-y-1">
                        <a href="{{ route('admin.teachers.index') }}"
                           class="sidebar-link flex items-center gap-3 px-4 py-2 rounded-lg transition-all text-sm text-white {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher w-4"></i>
                            <span>Teachers</span>
                        </a>
                        <a href="{{ route('admin.students.index') }}"
                           class="sidebar-link flex items-center gap-3 px-4 py-2 rounded-lg transition-all text-sm text-white {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                            <i class="fas fa-user-graduate w-4"></i>
                            <span>Students</span>
                        </a>
                        <a href="{{ route('admin.parents.index') }}"
                           class="sidebar-link flex items-center gap-3 px-4 py-2 rounded-lg transition-all text-sm text-white {{ request()->routeIs('admin.parents.*') ? 'active' : '' }}">
                            <i class="fas fa-user-friends w-4"></i>
                            <span>Parents</span>
                        </a>
                    </div>
                </div>

                <!-- Reports -->
                <a href="{{ route('admin.reports.index') }}"
                   class="sidebar-link flex items-center gap-3 px-6 py-3 mx-3 rounded-xl transition-all text-white {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-pdf w-5"></i>
                    <span class="font-medium">Reports</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}"
                   class="sidebar-link flex items-center gap-3 px-6 py-3 mx-3 rounded-xl transition-all text-white {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-gear w-5"></i>
                    <span class="font-medium">Settings</span>
                </a>
            </nav>

            <!-- Logout - Blue section -->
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
                        <div class="desktop-title">
                            <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                        </div>
                    </div>

                    <!-- Right Side: User -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#5B8DEF] to-[#7FD6C2] flex items-center justify-center text-white font-bold">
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
                <!-- Session Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('warning'))
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-4 rounded-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                        {{ session('warning') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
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
    </script>

    @stack('scripts')
</body>
</html>
