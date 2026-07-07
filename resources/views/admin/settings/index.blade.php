@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="max-w-2xl">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">⚙️ Settings</h2>
        <p class="text-gray-500">Manage your account settings</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-green-500"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Settings Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-user-circle text-[#5B8DEF]"></i>
                Profile Information
            </h3>

            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition">
                </div>
            </div>

            <hr class="my-6 border-gray-200">

            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-lock text-[#5B8DEF]"></i>
                Change Password
            </h3>

            <div class="space-y-4">
                <!-- Current Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <input type="password" name="current_password"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                           placeholder="Enter current password to change">
                    <p class="text-xs text-gray-400 mt-1">Required only if you want to change password</p>
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="new_password"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                           placeholder="Leave blank to keep current password">
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                           placeholder="Confirm new password">
                </div>
            </div>

            <hr class="my-6 border-gray-200">

            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-key text-[#5B8DEF]"></i>
                Session Lock Code
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lock Code (4 digits)</label>
                    <input type="text" name="lock_code" maxlength="4" pattern="[0-9]{4}"
                           value="{{ old('lock_code', $user->lock_code ?? '1234') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF] focus:border-[#5B8DEF] transition"
                           placeholder="4-digit lock code">
                    <p class="text-xs text-gray-400 mt-1">Used for locking student sessions</p>
                </div>
            </div>

            <!-- Save Button -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <button type="submit" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-6 py-2.5 rounded-xl transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
