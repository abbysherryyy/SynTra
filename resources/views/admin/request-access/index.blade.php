@extends('layouts.admin')

@section('title', 'Access Requests')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">📋 Access Requests</h2>
            <p class="text-gray-500">Review and manage account access requests</p>
        </div>
        <div>
            @if(isset($pendingCount) && $pendingCount > 0)
                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                    {{ $pendingCount }} Pending
                </span>
            @endif
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 border-b border-gray-200">
        <a href="{{ route('admin.request-access.index') }}?filter=pending"
           class="px-4 py-2 text-sm font-medium {{ ($filter ?? 'pending') == 'pending' ? 'text-[#5B8DEF] border-b-2 border-[#5B8DEF]' : 'text-gray-500 hover:text-gray-700' }}">
            Pending
            @if($pendingCount > 0)
                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5 ml-1">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.request-access.index') }}?filter=all"
           class="px-4 py-2 text-sm font-medium {{ ($filter ?? 'pending') == 'all' ? 'text-[#5B8DEF] border-b-2 border-[#5B8DEF]' : 'text-gray-500 hover:text-gray-700' }}">
            All
        </a>
        <a href="{{ route('admin.request-access.index') }}?filter=approved"
           class="px-4 py-2 text-sm font-medium {{ ($filter ?? 'pending') == 'approved' ? 'text-[#5B8DEF] border-b-2 border-[#5B8DEF]' : 'text-gray-500 hover:text-gray-700' }}">
            Approved
        </a>
        <a href="{{ route('admin.request-access.index') }}?filter=rejected"
           class="px-4 py-2 text-sm font-medium {{ ($filter ?? 'pending') == 'rejected' ? 'text-[#5B8DEF] border-b-2 border-[#5B8DEF]' : 'text-gray-500 hover:text-gray-700' }}">
            Rejected
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">#</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Name</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Role</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Child Name</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Status</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Date</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500 w-44">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allRequests ?? $pendingRequests ?? [] as $index => $request)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-800">{{ $request->name }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $request->email }}</td>
                        <td class="py-3 px-4 text-sm">
                            <span class="capitalize px-2 py-1 rounded-full text-xs
                                {{ $request->role == 'teacher' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $request->role == 'therapist' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $request->role == 'parent' ? 'bg-green-100 text-green-700' : '' }}">
                                {{ $request->role }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $request->child_name ?? '—' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $request->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $request->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $request->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $request->created_at->format('M d, Y') }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-1">
                                <a href="{{ route('admin.request-access.show', $request) }}"
                                   class="text-blue-500 hover:text-blue-700 transition p-1" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($request->status == 'pending')
                                    <form method="POST" action="{{ route('admin.request-access.approve', $request) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700 transition p-1" title="Approve">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.request-access.reject', $request) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-red-400 hover:text-red-600 transition p-1" title="Reject" onclick="return confirm('Reject this request?')">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.request-access.destroy', $request) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-gray-600 transition p-1" title="Delete" onclick="return confirm('Delete this request?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-gray-400">
                            <div class="text-4xl mb-2">📭</div>
                            <p>No access requests found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
