@extends('layouts.admin')

@section('title', 'Teachers Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👩‍🏫 Teachers</h2>
            <p class="text-gray-500">Manage all teachers in the system</p>
        </div>
        <button onclick="openAddModal()" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-4 py-2 rounded-xl transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Teacher
        </button>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-2xl shadow-sm p-4 border border-gray-100">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="🔍 Search by name or email..."
                       class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
            </div>
            <div>
                <select id="roleFilter" class="border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                    <option value="all">All Roles</option>
                    <option value="teacher">Teacher</option>
                    <option value="therapist">Therapist</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500 w-12">#</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Name</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Email</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Role</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Students</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500 w-24">Actions</th>
                    </tr>
                </thead>
                <tbody id="teachersTableBody">
                    @foreach($teachers as $index => $teacher)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition teacher-row"
                        data-name="{{ strtolower($teacher->name) }}"
                        data-email="{{ strtolower($teacher->email) }}"
                        data-role="{{ $teacher->role }}">
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-800">{{ $teacher->name }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $teacher->email }}</td>
                        <td class="py-3 px-4">
                            <span class="text-xs px-3 py-1 rounded-full
                                @if($teacher->role == 'admin') bg-red-100 text-red-600
                                @elseif($teacher->role == 'therapist') bg-purple-100 text-purple-600
                                @else bg-blue-100 text-blue-600 @endif">
                                {{ ucfirst($teacher->role) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $teacher->students_count }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-green-500 hover:text-green-700 transition" title="View Students">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openEditModal({{ $teacher->id }})" class="text-blue-500 hover:text-blue-700 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteTeacher({{ $teacher->id }}, '{{ $teacher->name }}')" class="text-red-400 hover:text-red-600 transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100 text-sm text-gray-500">
            Showing {{ $teachers->count() }} teachers
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">➕ Add New Teacher</h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        <form id="addForm" method="POST" action="{{ route('admin.teachers.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password * (Default: password123)</label>
                    <input type="text" name="password" value="password123" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                    <select name="role" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="teacher">Teacher</option>
                        <option value="therapist">Therapist</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">➕ Add Teacher</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">✏️ Edit Teacher</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" id="editName" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" id="editEmail" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password (leave blank to keep current)</label>
                    <input type="text" name="password" id="editPassword" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]" placeholder="Enter new password to change">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                    <select name="role" id="editRole" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="teacher">Teacher</option>
                        <option value="therapist">Therapist</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">💾 Update Teacher</button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const role = document.getElementById('roleFilter').value;
        const rows = document.querySelectorAll('.teacher-row');

        rows.forEach(row => {
            const name = row.dataset.name;
            const email = row.dataset.email;
            const rowRole = row.dataset.role;

            const matchSearch = name.includes(search) || email.includes(search);
            const matchRole = role === 'all' || rowRole === role;

            row.style.display = matchSearch && matchRole ? '' : 'none';
        });
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('roleFilter').addEventListener('change', filterTable);

    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
        document.getElementById('addModal').classList.add('flex');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('addModal').classList.remove('flex');
        document.getElementById('addForm').reset();
    }

    function openEditModal(id) {
        fetch(`/admin/teachers/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editForm').action = `/admin/teachers/${id}`;
                document.getElementById('editName').value = data.name;
                document.getElementById('editEmail').value = data.email;
                document.getElementById('editRole').value = data.role;
                document.getElementById('editPassword').value = '';

                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
            });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
        document.getElementById('editForm').reset();
    }

    function deleteTeacher(id, name) {
        if (confirm(`Are you sure you want to delete "${name}"?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/teachers/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    document.getElementById('addModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddModal();
    });
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });
</script>
@endsection
