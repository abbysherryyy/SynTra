@extends('layouts.app-full')

@section('title', 'Schedule Builder')

@section('page_title', 'Schedule Builder')

@section('content')
<style>
    .library-sidebar {
        background: #F8FAFC;
        border-radius: 16px;
        border: 1px solid #E2E8F0;
        padding: 16px;
        height: fit-content;
        max-height: 600px;
        overflow-y: auto;
    }
    .library-card {
        transition: all 0.2s ease;
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .library-card:hover {
        border-color: #5B8DEF;
        box-shadow: 0 4px 12px rgba(91, 141, 239, 0.12);
    }
    .sequence-item {
        transition: all 0.2s ease;
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: grab;
    }
    .sequence-item:active {
        cursor: grabbing;
    }
    .sequence-item:hover {
        border-color: #CBD5E1;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .sequence-item.dragging {
        opacity: 0.4;
    }
    .category-badge {
        font-size: 0.6rem;
        padding: 2px 10px;
        border-radius: 20px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .category-badge.Literacy { background: #DBEAFE; color: #1D4ED8; }
    .category-badge.Academic { background: #D1FAE5; color: #065F46; }
    .category-badge.Creative { background: #FCE7F3; color: #BE185D; }
    .category-badge.Physical { background: #FEF3C7; color: #92400E; }
    .category-badge.Sensory { background: #E0E7FF; color: #3730A3; }
    .category-badge.Daily { background: #FFE4E6; color: #BE123C; }
    .category-badge.Custom { background: #F3E8FF; color: #6B21A8; }
    .duration-input {
        width: 48px;
        padding: 2px 4px;
        text-align: center;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .duration-input:focus {
        outline: none;
        border-color: #5B8DEF;
        box-shadow: 0 0 0 3px rgba(91, 141, 239, 0.15);
    }
    .btn-add {
        background: #5B8DEF;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    .btn-add:hover {
        background: #4A7BD6;
    }
    .btn-delete {
        background: none;
        border: none;
        color: #94A3B8;
        cursor: pointer;
        font-size: 1rem;
        transition: color 0.2s;
        padding: 4px;
        flex-shrink: 0;
    }
    .btn-delete:hover {
        color: #EF4444;
    }
    .filter-btn {
        font-size: 0.7rem;
        padding: 4px 12px;
        border-radius: 20px;
        border: 1px solid #E2E8F0;
        background: white;
        color: #64748B;
        cursor: pointer;
        transition: all 0.2s;
    }
    .filter-btn:hover {
        border-color: #94A3B8;
    }
    .filter-btn.active {
        background: #5B8DEF;
        color: white;
        border-color: #5B8DEF;
    }
    .drag-indicator-top {
        border-top: 3px solid #5B8DEF !important;
    }
    .drag-indicator-bottom {
        border-bottom: 3px solid #5B8DEF !important;
    }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <a href="{{ route('dashboard') }}" class="text-[#5B8DEF] hover:underline text-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mt-1">{{ $student->student_code }}'s Schedule</h2>
        </div>
        <button onclick="saveSchedule()" class="bg-[#5B8DEF] text-white px-6 py-2.5 rounded-xl hover:bg-[#4A7BD6] transition flex items-center gap-2 text-sm font-medium">
            <i class="fas fa-save"></i> Save Schedule
        </button>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT: Activity Library Sidebar -->
        <div class="lg:col-span-3">
            <div class="library-sidebar">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                        <i class="fas fa-book text-[#5B8DEF]"></i>
                        Activity Library
                    </h3>
                    <span class="text-xs text-gray-400">(Click + to add)</span>
                </div>

                <!-- Category Filters -->
                <div class="flex gap-1.5 mb-3 flex-wrap">
                    <button class="filter-btn active" data-category="all">All</button>
                    <button class="filter-btn" data-category="Literacy">Literacy</button>
                    <button class="filter-btn" data-category="Academic">Academic</button>
                    <button class="filter-btn" data-category="Creative">Creative</button>
                    <button class="filter-btn" data-category="Physical">Physical</button>
                    <button class="filter-btn" data-category="Sensory">Sensory</button>
                    <button class="filter-btn" data-category="Daily Living">Daily</button>
                </div>

                <!-- Library List -->
                <div id="libraryContainer" class="space-y-1.5 max-h-[400px] overflow-y-auto pr-1">
                    <?php if(isset($libraryActivities) && $libraryActivities->count() > 0): ?>
                        <?php foreach($libraryActivities as $activity): ?>
                        <div class="library-card"
                             data-name="<?php echo $activity->name; ?>"
                             data-icon="<?php echo $activity->icon; ?>"
                             data-duration="<?php echo $activity->duration; ?>"
                             data-category="<?php echo $activity->category; ?>">
                            <div class="flex items-center gap-2 flex-1 min-w-0">
                                <span class="text-xl flex-shrink-0"><?php echo $activity->icon; ?></span>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-gray-800 text-sm truncate"><?php echo $activity->name; ?></p>
                                    <div class="flex items-center gap-1.5">
                                        <span class="category-badge <?php echo $activity->category; ?>"><?php echo $activity->category; ?></span>
                                        <span class="text-xs text-gray-400"><?php echo $activity->duration; ?>m</span>
                                    </div>
                                </div>
                            </div>
                            <button class="btn-add" onclick="addActivity('<?php echo $activity->name; ?>', '<?php echo $activity->icon; ?>', <?php echo $activity->duration; ?>, '<?php echo $activity->category; ?>')" title="Add to sequence">
                                +
                            </button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-8 text-gray-400">
                            <p class="text-sm">No activities in library.</p>
                            <p class="text-xs">Add custom activities below.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Add Custom Activity Button -->
                <button onclick="openCustomModal()" class="w-full mt-3 border-2 border-dashed border-gray-300 rounded-xl p-2.5 text-gray-500 hover:border-[#5B8DEF] hover:text-[#5B8DEF] transition flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-plus-circle"></i> Add Custom Activity
                </button>
            </div>
        </div>

        <!-- RIGHT: Session Sequence -->
        <div class="lg:col-span-9">
            <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-list-ol text-[#7FD6C2]"></i>
                        Session Sequence
                    </h3>
                    <span class="text-xs text-gray-400">(Drag to reorder)</span>
                </div>

                <!-- Sequence Container -->
                <div id="sequenceContainer" class="space-y-2 max-h-[450px] overflow-y-auto pr-1 min-h-[150px] border-2 border-dashed border-gray-200 rounded-xl p-3">
                    <?php if($activities->count() > 0): ?>
                        <?php foreach($activities as $index => $activity): ?>
                        <div class="sequence-item" data-index="<?php echo $index; ?>" draggable="true">
                            <span class="text-sm font-bold text-gray-400 w-6 flex-shrink-0"><?php echo $index + 1; ?></span>
                            <span class="text-xl flex-shrink-0"><?php echo $activity->icon; ?></span>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-800 text-sm"><?php echo $activity->name; ?></p>
                                <div class="flex items-center gap-2">
                                    <span class="category-badge <?php echo $activity->category ?? 'Custom'; ?>"><?php echo $activity->category ?? 'Custom'; ?></span>
                                    <input type="number" class="duration-input" value="<?php echo $activity->duration; ?>" min="1" max="60">
                                    <span class="text-xs text-gray-400">min</span>
                                </div>
                            </div>
                            <button onclick="removeSequenceItem(this)" class="btn-delete" title="Remove from sequence">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div id="emptySequence" class="text-center py-10 text-gray-400">
                            <div class="text-5xl mb-3">📋</div>
                            <p class="text-sm font-medium">No activities yet</p>
                            <p class="text-xs">Click + on library activities to add</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Summary -->
                <?php
                    $totalMinutes = $activities->sum('duration');
                    $hours = floor($totalMinutes / 60);
                    $minutes = $totalMinutes % 60;
                    $totalDisplay = '';
                    if ($hours > 0) {
                        $totalDisplay = $hours . 'h ';
                    }
                    if ($minutes > 0 || $hours == 0) {
                        $totalDisplay .= $minutes . 'm';
                    }
                ?>
                <div id="summaryContainer" class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                    <div>
                        <span id="activityCount" class="text-sm font-medium text-gray-800"><?php echo $activities->count(); ?></span>
                        <span class="text-sm text-gray-500"> activities</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-800">⏱️ <span id="totalDuration"><?php echo $totalDisplay ?: '0m'; ?></span></span>
                    </div>
                    <div>
                        <button onclick="clearAllActivities()" class="text-xs text-red-400 hover:text-red-600 transition">
                            <i class="fas fa-trash-alt"></i> Clear All
                        </button>
                    </div>
                    <!-- Clear All Confirmation Modal -->
                    <div id="clearConfirmModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center" onclick="if(event.target === this) closeClearConfirm()">
                        <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 text-xl">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">Clear All Activities?</h3>
                            </div>
                            <p class="text-gray-600 mb-6">This will remove all activities from the session sequence. This action cannot be undone.</p>
                            <div class="flex gap-3">
                                <button onclick="closeClearConfirm()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-2.5 rounded-xl transition font-medium">
                                    Cancel
                                </button>
                                <button onclick="confirmClearAll()" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-xl transition font-medium flex items-center justify-center gap-2">
                                    <i class="fas fa-trash-alt"></i> Yes, Clear All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Activity Modal -->
<div id="customModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">➕ Create Custom Activity</h3>
            <button onclick="closeCustomModal()" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>

        <form id="customActivityForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Activity Name *</label>
                <input type="text" id="customName" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Choose Icon</label>
                <div class="grid grid-cols-6 gap-2">
                    <?php
                    $icons = ['📚','🎨','🔢','🎵','🏃','🧘','📖','✏️','🎯','🌟','🌈','🎪','🧩','🔤','🖍️','🌳','🧼','🍎','🪥','🧹','🎮','💃','🌬️','🐶','🐱','🦁'];
                    foreach($icons as $icon): ?>
                    <button type="button" onclick="selectIcon('<?php echo $icon; ?>')" class="icon-option text-2xl p-2 rounded-lg border border-gray-200 hover:border-[#5B8DEF] transition">
                        <?php echo $icon; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="customIcon" value="📚">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select id="customCategory" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
                    <option value="Literacy">Literacy</option>
                    <option value="Academic">Academic</option>
                    <option value="Creative">Creative</option>
                    <option value="Physical">Physical</option>
                    <option value="Sensory">Sensory</option>
                    <option value="Daily Living">Daily Living</option>
                    <option value="Custom">Custom</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                <input type="number" id="customDuration" value="10" min="1" max="60" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#5B8DEF]">
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeCustomModal()" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-[#5B8DEF] text-white py-2 rounded-xl hover:bg-[#4A7BD6] transition">➕ Add to Schedule</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ============================================================
    // HELPERS
    // ============================================================
    let selectedIcon = '📚';

    function selectIcon(icon) {
        selectedIcon = icon;
        document.querySelectorAll('.icon-option').forEach(el => {
            el.classList.remove('ring-2', 'ring-[#5B8DEF]', 'bg-[#5B8DEF]/10');
        });
        event.target.classList.add('ring-2', 'ring-[#5B8DEF]', 'bg-[#5B8DEF]/10');
        document.getElementById('customIcon').value = icon;
    }

    // ============================================================
    // CATEGORY FILTER
    // ============================================================
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.library-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ============================================================
    // ADD ACTIVITY - FIXED
    // ============================================================
    function addActivity(name, icon, duration, category) {
        console.log('Adding:', name, icon, duration, category);

        const activity = {
            name: name,
            icon: icon,
            duration: duration,
            category: category
        };
        addSequenceItem(activity);
    }

    // ============================================================
    // ADD SEQUENCE ITEM
    // ============================================================
    function addSequenceItem(activity) {
        console.log('addSequenceItem called with:', activity);

        const container = document.getElementById('sequenceContainer');
        const empty = document.getElementById('emptySequence');
        if (empty) empty.remove();

        const items = container.querySelectorAll('.sequence-item');
        const nextNumber = items.length + 1;

        const div = document.createElement('div');
        div.className = 'sequence-item';
        div.draggable = true;
        div.innerHTML = `
            <span class="text-sm font-bold text-gray-400 w-6 flex-shrink-0">${nextNumber}</span>
            <span class="text-xl flex-shrink-0">${activity.icon || '📋'}</span>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 text-sm">${activity.name}</p>
                <div class="flex items-center gap-2">
                    <span class="category-badge ${activity.category || 'Custom'}">${activity.category || 'Custom'}</span>
                    <input type="number" class="duration-input" value="${activity.duration || 5}" min="1" max="60">
                    <span class="text-xs text-gray-400">min</span>
                </div>
            </div>
            <button onclick="removeSequenceItem(this)" class="btn-delete" title="Remove from sequence">
                <i class="fas fa-trash-alt"></i>
            </button>
        `;

        container.appendChild(div);
        renumberItems();
        updateSummary();
    }

    // ============================================================
    // REMOVE SEQUENCE ITEM
    // ============================================================
    function removeSequenceItem(btn) {
        btn.closest('.sequence-item').remove();
        updateSummary();
        renumberItems();
        checkEmpty();
    }

    function checkEmpty() {
        const container = document.getElementById('sequenceContainer');
        if (container.querySelectorAll('.sequence-item').length === 0) {
            container.innerHTML = `
                <div id="emptySequence" class="text-center py-10 text-gray-400">
                    <div class="text-5xl mb-3">📋</div>
                    <p class="text-sm font-medium">No activities yet</p>
                    <p class="text-xs">Click + on library activities to add</p>
                </div>
            `;
        }
    }

    // ============================================================
    // CLEAR ALL
    // ============================================================
    function clearAllActivities() {
        // Show the confirmation modal instead of confirm()
        document.getElementById('clearConfirmModal').classList.remove('hidden');
        document.getElementById('clearConfirmModal').classList.add('flex');
    }

    function closeClearConfirm() {
        document.getElementById('clearConfirmModal').classList.add('hidden');
        document.getElementById('clearConfirmModal').classList.remove('flex');
    }

    function confirmClearAll() {
        // Close the modal
        closeClearConfirm();

        // Remove all activities
        const items = document.querySelectorAll('.sequence-item');
        items.forEach(item => item.remove());
        updateSummary();
        checkEmpty();

        showNotification('🗑️ All activities cleared.', 'info');
    }

    // ============================================================
    // RE-NUMBER
    // ============================================================
    function renumberItems() {
        document.querySelectorAll('.sequence-item').forEach((item, idx) => {
            const span = item.querySelector('.w-6');
            if (span) span.textContent = idx + 1;
        });
    }

    // ============================================================
    // UPDATE SUMMARY
    // ============================================================
    function updateSummary() {
        const items = document.querySelectorAll('.sequence-item');
        let total = 0;
        items.forEach(item => {
            const input = item.querySelector('.duration-input');
            if (input) {
                const val = parseInt(input.value);
                if (!isNaN(val)) total += val;
            }
        });

        document.getElementById('activityCount').textContent = items.length;

        const hours = Math.floor(total / 60);
        const mins = total % 60;
        let display = '';
        if (hours > 0) display = hours + 'h ';
        if (mins > 0 || hours == 0) display += mins + 'm';
        document.getElementById('totalDuration').textContent = display || '0m';
    }

    // ============================================================
    // DRAG TO REORDER WITHIN SEQUENCE
    // ============================================================
    const seqContainer = document.getElementById('sequenceContainer');
    let dragItem = null;

    seqContainer.addEventListener('dragstart', function(e) {
        const item = e.target.closest('.sequence-item');
        if (item) {
            dragItem = item;
            item.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', 'move');
        }
    });

    seqContainer.addEventListener('dragend', function(e) {
        const item = e.target.closest('.sequence-item');
        if (item) {
            item.classList.remove('dragging');
        }
        document.querySelectorAll('.sequence-item').forEach(el => {
            el.classList.remove('drag-indicator-top', 'drag-indicator-bottom');
        });
        dragItem = null;
    });

    seqContainer.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';

        const target = e.target.closest('.sequence-item');
        if (target && dragItem && target !== dragItem) {
            const rect = target.getBoundingClientRect();
            const midY = rect.top + rect.height / 2;
            document.querySelectorAll('.sequence-item').forEach(el => {
                el.classList.remove('drag-indicator-top', 'drag-indicator-bottom');
            });
            if (e.clientY < midY) {
                target.classList.add('drag-indicator-top');
            } else {
                target.classList.add('drag-indicator-bottom');
            }
        }
    });

    seqContainer.addEventListener('dragleave', function(e) {
        const target = e.target.closest('.sequence-item');
        if (target) {
            target.classList.remove('drag-indicator-top', 'drag-indicator-bottom');
        }
    });

    seqContainer.addEventListener('drop', function(e) {
        e.preventDefault();

        const target = e.target.closest('.sequence-item');
        if (target && dragItem && target !== dragItem) {
            const rect = target.getBoundingClientRect();
            const midY = rect.top + rect.height / 2;

            const clone = dragItem.cloneNode(true);
            dragItem.remove();

            if (e.clientY < midY) {
                seqContainer.insertBefore(clone, target);
            } else {
                seqContainer.insertBefore(clone, target.nextSibling);
            }

            document.querySelectorAll('.sequence-item').forEach(el => {
                el.classList.remove('drag-indicator-top', 'drag-indicator-bottom');
                el.classList.remove('dragging');
            });

            renumberItems();
            updateSummary();
        }
        dragItem = null;
    });

    // ============================================================
    // DURATION CHANGE
    // ============================================================
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('duration-input')) {
            updateSummary();
        }
    });

    // ============================================================
    // CUSTOM ACTIVITY MODAL
    // ============================================================
    function openCustomModal() {
        document.getElementById('customModal').classList.remove('hidden');
        document.getElementById('customModal').classList.add('flex');
    }

    function closeCustomModal() {
        document.getElementById('customModal').classList.add('hidden');
        document.getElementById('customModal').classList.remove('flex');
        document.getElementById('customActivityForm').reset();
    }

    document.getElementById('customModal').addEventListener('click', function(e) {
        if (e.target === this) closeCustomModal();
    });

    document.getElementById('customActivityForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('customName').value;
        const icon = document.getElementById('customIcon').value;
        const category = document.getElementById('customCategory').value;
        const duration = parseInt(document.getElementById('customDuration').value);

        if (!name) {
            showNotification('⚠️ Please enter an activity name.', 'warning');
            return;
        }

        addActivity(name, icon, duration, category);
        closeCustomModal();
    });

    // ============================================================
    // SAVE SCHEDULE
    // ============================================================
    function saveSchedule() {
        const items = document.querySelectorAll('.sequence-item');
        const activities = [];

        items.forEach(item => {
            const name = item.querySelector('.font-semibold')?.textContent || '';
            const durationInput = item.querySelector('.duration-input');
            const icon = item.querySelector('.text-xl')?.textContent || '📋';
            activities.push({
                name: name,
                icon: icon,
                duration: parseInt(durationInput?.value) || 5
            });
        });

        if (activities.length === 0) {
            showNotification('⚠️ Please add at least one activity.', 'warning');
            return;
        }

        fetch('{{ route("schedule.save", $student) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ activities: activities })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Schedule saved successfully!', 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('❌ Error saving schedule. Please try again.', 'error');
        });
    }
</script>
@endsection
