@extends('layouts.admin')

@section('title', 'Parents Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👪 Parents</h2>
            <p class="text-gray-500">Manage all parents in the system</p>
        </div>
        <button onclick="openAddModal()" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-4 py-2 rounded-xl transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Parent
        </button>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-2xl shadow-sm p-4 border border-gray-100">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="🔍 Search by name, email or child..."
                       class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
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
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Child</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Phone</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500 w-32">Actions</th>
                    </tr>
                </thead>
                <tbody id="parentsTableBody">
                    @foreach($parents as $index => $parent)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition parent-row"
                        data-name="{{ strtolower($parent->name) }}"
                        data-email="{{ strtolower($parent->email) }}"
                        data-child="{{ strtolower($parent->student->student_code ?? '') }}">
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-800">{{ $parent->name }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $parent->email }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">
                            @if($parent->student)
                                <a href="{{ route('admin.students.show', $parent->student) }}" class="text-[#5B8DEF] hover:underline">
                                    {{ $parent->student->student_code }}
                                </a>
                            @else
                                <span class="text-gray-400">Unassigned</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $parent->phone ?? '—' }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-3">
                                <!-- View parents Button -->
                                @if($parent->student)
                                    <a href="{{ route('admin.parents.show', $parent->student) }}"
                                       class="text-green-500 hover:text-green-700 transition text-base"
                                       title="View Student">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @else
                                    <span class="text-gray-300 text-base" title="No student assigned">
                                        <i class="fas fa-eye-slash"></i>
                                    </span>
                                @endif

                                <!-- Edit Button -->
                                <button onclick="openEditModal({{ $parent->id }})"
                                        class="text-blue-500 hover:text-blue-700 transition text-base"
                                        title="Edit Parent">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <!-- Delete Button -->
                                <button onclick="deleteParent({{ $parent->id }}, '{{ $parent->name }}')"
                                        class="text-red-400 hover:text-red-600 transition text-base"
                                        title="Delete Parent">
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
            Showing {{ $parents->count() }} parents
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">➕ Add New Parent</h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        <form id="addForm" method="POST" action="{{ route('admin.parents.store') }}">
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Child *</label>
                    <select name="student_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="">Select Child</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->student_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (optional)</label>
                    <input type="text" name="phone" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]" placeholder="012-3456789">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">➕ Add Parent</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">✏️ Edit Parent</h3>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Child *</label>
                    <select name="student_id" id="editStudent" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->student_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" id="editPhone" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]" placeholder="012-3456789">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">💾 Update Parent</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Search
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('.parent-row');

        rows.forEach(row => {
            const name = row.dataset.name;
            const email = row.dataset.email;
            const child = row.dataset.child;
            const match = name.includes(search) || email.includes(search) || child.includes(search);
            row.style.display = match ? '' : 'none';
        });
    });

    // Add Modal
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
        document.getElementById('addModal').classList.add('flex');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('addModal').classList.remove('flex');
        document.getElementById('addForm').reset();
    }

    // Edit Modal
    function openEditModal(id) {
        fetch(`/admin/parents/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editForm').action = `/admin/parents/${id}`;
                document.getElementById('editName').value = data.parent.name;
                document.getElementById('editEmail').value = data.parent.email;
                document.getElementById('editStudent').value = data.parent.student_id;
                document.getElementById('editPhone').value = data.parent.phone || '';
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

    // Delete
    function deleteParent(id, name) {
        if (confirm(`Are you sure you want to delete "${name}"?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/parents/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Close modals on outside click
    document.getElementById('addModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddModal();
    });
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });
</script>
@endsection
