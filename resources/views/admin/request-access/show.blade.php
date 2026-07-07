@extends('layouts.admin')

@section('title', 'Request Details')

@section('content')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.request-access.index') }}" class="text-[#5B8DEF] hover:underline flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Requests
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-[#5B8DEF]/10 flex items-center justify-center text-3xl text-[#5B8DEF]">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $request->name }}</h2>
                <p class="text-gray-500">{{ $request->email }}</p>
                <span class="text-sm px-2 py-1 rounded-full
                    {{ $request->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $request->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $request->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ ucfirst($request->status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-800">{{ $request->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800">{{ $request->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="font-medium text-gray-800 capitalize">{{ $request->role }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Child Name</p>
                <p class="font-medium text-gray-800">{{ $request->child_name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="font-medium text-gray-800 capitalize">{{ $request->status }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Submitted</p>
                <p class="font-medium text-gray-800">{{ $request->created_at->format('F d, Y H:i') }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Message</p>
                <p class="font-medium text-gray-800 bg-gray-50 p-4 rounded-xl">{{ $request->message ?? 'No message provided' }}</p>
            </div>
        </div>

        @if($request->status == 'pending')
        <div class="flex gap-3 mt-6 pt-6 border-t border-gray-100">
            <form method="POST" action="{{ route('admin.request-access.approve', $request) }}">
                @csrf
                @method('PUT')
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-xl transition">
                    <i class="fas fa-check"></i> Approve
                </button>
            </form>
            <form method="POST" action="{{ route('admin.request-access.reject', $request) }}">
                @csrf
                @method('PUT')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl transition">
                    <i class="fas fa-times"></i> Reject
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
