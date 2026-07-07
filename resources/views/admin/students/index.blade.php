@extends('layouts.admin')

@section('title', 'Students Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">👧 Students</h2>
            <p class="text-gray-500">Manage all students in the system</p>
        </div>
        <button onclick="openAddModal()" class="bg-[#5B8DEF] hover:bg-[#4A7BD6] text-white px-4 py-2 rounded-xl transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Student
        </button>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-2xl shadow-sm p-4 border border-gray-100">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="🔍 Search by student code or teacher..."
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
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Avatar</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Student Code</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Teacher</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Parent</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500">Created</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-500 w-28">Actions</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    @foreach($students as $index => $student)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition student-row"
                        data-code="{{ strtolower($student->student_code) }}"
                        data-teacher="{{ strtolower($student->teacher->name ?? '') }}">
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-2xl">{{ $student->avatar ?? '👧' }}</td>
                        <td class="py-3 px-4 text-sm font-medium text-gray-800">{{ $student->student_code }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $student->teacher->name ?? 'Unassigned' }}</td>
                        <td class="py-3 px-4 text-sm text-gray-600">
                            @if($student->parent)
                                <a href="{{ route('admin.parents.show', $student->parent) }}" class="text-[#5B8DEF] hover:underline">
                                    {{ $student->parent->name }}
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-500">{{ $student->created_at_date ? date('M d, Y', strtotime($student->created_at_date)) : '—' }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-green-500 hover:text-green-700 transition" title="View Progress">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openEditModal({{ $student->id }})" class="text-blue-500 hover:text-blue-700 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteStudent({{ $student->id }}, '{{ $student->student_code }}')" class="text-red-400 hover:text-red-600 transition" title="Delete">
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
            Showing {{ $students->count() }} students
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">➕ Add New Student</h3>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        <form id="addForm" method="POST" action="{{ route('admin.students.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student Code *</label>
                    <input type="text" name="student_code" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assign to Teacher *</label>
                    <select name="teacher_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- ✅ Avatar Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Avatar / Gender</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer p-3 border-2 border-gray-200 rounded-xl hover:border-[#5B8DEF] transition has-[:checked]:border-[#5B8DEF] has-[:checked]:bg-[#5B8DEF]/5">
                            <input type="radio" name="avatar" value="👦" checked>
                            <span class="text-2xl">👦</span>
                            <span class="text-sm text-gray-600">Boy</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer p-3 border-2 border-gray-200 rounded-xl hover:border-[#5B8DEF] transition has-[:checked]:border-[#5B8DEF] has-[:checked]:bg-[#5B8DEF]/5">
                            <input type="radio" name="avatar" value="👧">
                            <span class="text-2xl">👧</span>
                            <span class="text-sm text-gray-600">Girl</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">➕ Add Student</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">✏️ Edit Student</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student Code *</label>
                    <input type="text" name="student_code" id="editCode" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assign to Teacher *</label>
                    <select name="teacher_id" id="editTeacher" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- ✅ Avatar Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Avatar / Gender</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer p-3 border-2 border-gray-200 rounded-xl hover:border-[#5B8DEF] transition has-[:checked]:border-[#5B8DEF] has-[:checked]:bg-[#5B8DEF]/5">
                            <input type="radio" name="avatar" value="👦" id="editAvatarBoy">
                            <span class="text-2xl">👦</span>
                            <span class="text-sm text-gray-600">Boy</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer p-3 border-2 border-gray-200 rounded-xl hover:border-[#5B8DEF] transition has-[:checked]:border-[#5B8DEF] has-[:checked]:bg-[#5B8DEF]/5">
                            <input type="radio" name="avatar" value="👧" id="editAvatarGirl">
                            <span class="text-2xl">👧</span>
                            <span class="text-sm text-gray-600">Girl</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">💾 Update Student</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Search
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('.student-row');

        rows.forEach(row => {
            const code = row.dataset.code;
            const teacher = row.dataset.teacher;
            const match = code.includes(search) || teacher.includes(search);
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
        fetch(`/admin/students/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editForm').action = `/admin/students/${id}`;
                document.getElementById('editCode').value = data.student.student_code;
                document.getElementById('editTeacher').value = data.student.teacher_id;

                // ✅ Set the correct avatar radio button
                const avatar = data.student.avatar || '👧';
                if (avatar === '👦') {
                    document.getElementById('editAvatarBoy').checked = true;
                } else {
                    document.getElementById('editAvatarGirl').checked = true;
                }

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
    function deleteStudent(id, code) {
        if (confirm(`Are you sure you want to delete "${code}"?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/students/${id}`;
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
