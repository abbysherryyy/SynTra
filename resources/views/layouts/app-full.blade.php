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

    <!-- Font Awesome -->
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

        /* Inline notification (matches session message style) */
        #notification {
            display: none;
            margin-bottom: 20px;
        }
        #notification.show {
            display: block;
        }
        #notification .notification-content {
            padding: 16px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid;
            font-weight: 500;
        }
        #notification .notification-content .icon {
            font-size: 1.25rem;
        }
        #notification.success .notification-content {
            background: #F0FDF4;
            border-color: #BBF7D0;
            color: #166534;
        }
        #notification.success .notification-content .icon {
            color: #22C55E;
        }
        #notification.error .notification-content {
            background: #FEF2F2;
            border-color: #FECACA;
            color: #991B1B;
        }
        #notification.error .notification-content .icon {
            color: #EF4444;
        }
        #notification.warning .notification-content {
            background: #FFFBEB;
            border-color: #FDE68A;
            color: #92400E;
        }
        #notification.warning .notification-content .icon {
            color: #F59E0B;
        }
        #notification.info .notification-content {
            background: #EFF6FF;
            border-color: #BFDBFE;
            color: #1E40AF;
        }
        #notification.info .notification-content .icon {
            color: #3B82F6;
        }
        #notification .dismiss {
            margin-left: auto;
            cursor: pointer;
            color: #9CA3AF;
            font-size: 1rem;
            transition: color 0.2s;
            background: none;
            border: none;
            padding: 4px;
        }
        #notification .dismiss:hover {
            color: #6B7280;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F8FAFC]">

    <!-- Top Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-10">
        <div class="px-8 py-4 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">@yield('page_title')</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#5B8DEF] to-[#7FD6C2] flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="text-sm">
                        <p class="font-medium text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="p-6">
        <!-- Inline Notification -->
        <div id="notification" class="">
            <div class="notification-content">
                <span class="icon"><i class="fas fa-check-circle"></i></span>
                <span id="notificationMessage"></span>
                <button class="dismiss" onclick="dismissNotification()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        // Notification System 
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageEl = document.getElementById('notificationMessage');
            const iconEl = notification.querySelector('.icon');

            if (!notification) return;

            // Reset
            notification.className = '';
            notification.classList.add('show');

            // Set icon
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };
            iconEl.innerHTML = `<i class="fas ${icons[type] || icons.success}"></i>`;

            // Set message
            messageEl.textContent = message;

            // Set type
            notification.classList.add(type);

            // Auto hide after 4 seconds
            clearTimeout(window.notificationTimeout);
            window.notificationTimeout = setTimeout(() => {
                notification.classList.remove('show');
            }, 4000);
        }

        function dismissNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('show');
        }

        function showSyniMessage(message, duration = 3000) {
            console.log('Syni says:', message);
        }
    </script>

    @stack('scripts')
</body>
</html>
