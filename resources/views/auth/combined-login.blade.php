<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SynTra - Login</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/syni-favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', sans-serif; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .role-btn {
            transition: all 0.3s ease;
            border: 2px solid #E2E8F0;
            background: white;
            cursor: pointer;
        }
        .role-btn:hover {
            border-color: #5B8DEF;
            background: #5B8DEF08;
        }
        .role-btn.active {
            border-color: #5B8DEF;
            background: #5B8DEF10;
            box-shadow: 0 0 0 4px rgba(91, 141, 239, 0.15);
        }
        .role-btn .icon { font-size: 1.8rem; }
        .role-btn .label { font-size: 0.75rem; font-weight: 600; color: #1E293B; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#5B8DEF]/10 to-[#7FD6C2]/10 flex items-center justify-center p-4">

    <div class="w-full max-w-5xl">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">

                <!-- LEFT SIDE -->
                <div class="bg-gradient-to-br from-[#5B8DEF] to-[#4A7BD6] p-10 lg:p-12 text-white flex flex-col justify-center min-h-[500px]">
                    <!-- Logo -->
                    <div class="text-center mb-6">
                        <div class="animate-float inline-block">
                            <svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="50" cy="85" rx="25" ry="5" fill="#00000030"/>
                                <path d="M25,55 Q20,38 38,32 Q42,15 65,20 Q82,15 88,32 Q98,38 92,55 Q98,68 88,73 Q82,85 65,80 Q42,85 38,73 Q20,68 25,55Z" fill="white" stroke="white" stroke-width="1.5"/>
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
                                <ellipse cx="30" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.4"/>
                                <ellipse cx="70" cy="51" rx="6" ry="4" fill="#FECDD3" opacity="0.4"/>
                            </svg>
                        </div>
                        <h1 class="text-3xl font-bold mt-3 tracking-tight">SynTra</h1>
                    </div>

                    <!-- Tagline -->
                    <p class="text-center text-white/90 text-lg font-medium mb-4">
                        Empowering special needs education,<br>one step at a time
                    </p>

                    <!-- Description -->
                    <p class="text-center text-white/80 text-sm leading-relaxed max-w-sm mx-auto mb-6">
                        Creating calm, structured routines that help special needs students learn, grow, and celebrate every achievement.
                    </p>

                    <!-- Features -->
                    <div class="space-y-2 max-w-sm mx-auto">
                        <div class="flex items-center gap-3 text-white/90 text-sm">
                            <span class="text-[#FFD166] text-lg">✅</span>
                            <span>Visual schedules & transitions</span>
                        </div>
                        <div class="flex items-center gap-3 text-white/90 text-sm">
                            <span class="text-[#FFD166] text-lg">✅</span>
                            <span>Real-time session control</span>
                        </div>
                        <div class="flex items-center gap-3 text-white/90 text-sm">
                            <span class="text-[#FFD166] text-lg">✅</span>
                            <span>Progress tracking & reports</span>
                        </div>
                        <div class="flex items-center gap-3 text-white/90 text-sm">
                            <span class="text-[#FFD166] text-lg">✅</span>
                            <span>Parent portal & home routines</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="p-8 lg:p-10 flex flex-col justify-center">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Welcome back</h2>
                        <p class="text-sm text-gray-500">Sign in to your SynTra account</p>
                    </div>

                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded-xl text-sm mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Role Selection -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">I am a...</label>
                            <div class="grid grid-cols-3 gap-3">
                                <button type="button" onclick="selectRole('teacher')" id="role-teacher" class="role-btn active rounded-xl p-3 text-center">
                                    <div class="icon">👩‍🏫</div>
                                    <div class="label">Teacher</div>
                                </button>
                                <button type="button" onclick="selectRole('parent')" id="role-parent" class="role-btn rounded-xl p-3 text-center">
                                    <div class="icon">👪</div>
                                    <div class="label">Parent</div>
                                </button>
                                <button type="button" onclick="selectRole('admin')" id="role-admin" class="role-btn rounded-xl p-3 text-center">
                                    <div class="icon">🔧</div>
                                    <div class="label">Admin</div>
                                </button>
                            </div>
                            <input type="hidden" name="role" id="selectedRole" value="teacher">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                                   placeholder="you@example.com">
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <input type="password" name="password" required
                                   class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                                   placeholder="••••••••">
                        </div>

                        <!-- Sign In Button -->
                        <button type="submit" class="w-full bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white py-2.5 rounded-xl font-medium transition flex items-center justify-center gap-2">
                            Sign in <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <!-- Request Access -->
                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-400">
                            Don't have an account? <a href="{{ route('request-access') }}" class="text-[#5B8DEF] hover:underline">Request access</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            // Update hidden input
            document.getElementById('selectedRole').value = role;

            // Update button styles
            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.getElementById('role-' + role).classList.add('active');
        }
    </script>
</body>
</html>
