<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SynTra - Request Access</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#5B8DEF]/10 to-[#7FD6C2]/10 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="animate-float inline-block">
                <svg width="60" height="60" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-auto">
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
            <h1 class="text-2xl font-bold text-gray-800 mt-3">SynTra</h1>
            <p class="text-sm text-gray-500">Request Access</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Request an Account</h2>
                <p class="text-sm text-gray-500">Fill in the form to request access</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded-xl text-sm mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('request-access.submit') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                        <select name="role" id="roleSelect" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="therapist" {{ old('role') == 'therapist' ? 'selected' : '' }}>Therapist</option>
                            <option value="parent" {{ old('role') == 'parent' ? 'selected' : '' }}>Parent</option>
                        </select>
                    </div>

                    <!-- Child Name (only for Parents) -->
                    <div id="childNameField" style="display: none;">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Child's Name / Code *</label>
                            <input type="text" name="child_name" value="{{ old('child_name') }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]"
                                placeholder="Enter your child's name or code">
                            <p class="text-xs text-gray-400 mt-1">If you're a parent, please enter your child's name</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message (optional)</label>
                        <textarea name="message" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">{{ old('message') }}</textarea>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white py-2.5 rounded-xl font-medium transition flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-sm text-gray-400">
                    Already have an account? <a href="{{ route('login') }}" class="text-[#5B8DEF] hover:underline">Sign in</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const childField = document.getElementById('childNameField');
            if (this.value === 'parent') {
                childField.style.display = 'block';
            } else {
                childField.style.display = 'none';
            }
        });

        // Check on load
        document.addEventListener('DOMContentLoaded', function() {
            const role = document.getElementById('roleSelect').value;
            const childField = document.getElementById('childNameField');
            if (role === 'parent') {
                childField.style.display = 'block';
            }
        });
    </script>

</body>
</html>
