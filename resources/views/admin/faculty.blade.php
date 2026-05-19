<x-layout title="Faculty">

    {{-- ══════════════════════════════════════════
         SIDEBAR
    ══════════════════════════════════════════ --}}
    <x-slot:aside>

        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Admin</span>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-xs font-semibold text-accent uppercase tracking-wider mb-4">Admin Menu</h3>
            <x-nav-link href="{{ route('admin.dashboard') }}" icon="home">Dashboard</x-nav-link>
            <x-nav-link href="{{ route('admin.grades.index') }}" icon="chart-bar">Grade Management</x-nav-link>
            <x-nav-link href="{{ route('admin.students.index') }}" icon="users">Students</x-nav-link>
            <x-nav-link href="{{ route('admin.faculties.index') }}" icon="book">Faculty</x-nav-link>
            <x-nav-link href="{{ route('admin.users.index') }}" icon="cog">Users</x-nav-link>
        </nav>

    </x-slot:aside>

    {{-- ══════════════════════════════════════════
         PAGE BANNER
    ══════════════════════════════════════════ --}}
    <div
        class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
        <h2 class="text-secondary text-2xl font-bold">Faculty Records</h2>
        <p class="text-secondary/80 font-semibold">Manage faculty members, subjects, and class schedules.</p>
    </div>

    {{-- ══════════════════════════════════════════
         CONTENT
    ══════════════════════════════════════════ --}}
    <div class="space-y-6 m-6">

        {{-- Flash --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <x-icons name="check-circle" class="w-4 h-4 shrink-0" />
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ── Add Forms Row ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Add Faculty --}}
            <div class="bg-white rounded-xl shadow-sm border border-secondary p-6">
                <p class="text-sm font-semibold text-primary mb-1">Add New Faculty</p>
                <p class="text-xs text-primary/50 mb-4">Link an existing <span class="font-semibold">teacher</span> user
                    account to a faculty profile.</p>

                @if ($availableTeacherUsers->isEmpty())
                    <p class="text-sm text-primary/50 py-2">
                        No unlinked teacher accounts found.
                        <a href="{{ route('admin.users.index') }}"
                            class="text-accent hover:underline font-semibold">Create a teacher user first →</a>
                    </p>
                @else
                    <form action="{{ route('admin.faculty.store') }}" method="POST" class="space-y-3">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">User Account</label>
                            <select name="user_id" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                <option value="" disabled selected>Select a teacher user</option>
                                @foreach ($availableTeacherUsers as $u)
                                    <option value="{{ $u->id }}"
                                        {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }} — {{ $u->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-primary/70 mb-1">First Name</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}"
                                    placeholder="First name" required
                                    class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-primary/70 mb-1">Last Name</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}"
                                    placeholder="Last name" required
                                    class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Department</label>
                            <select name="department" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                <option value="" disabled selected>Select department</option>
                                @forelse ($departments as $dept)
                                    <option value="{{ $dept->department_name }}"
                                        {{ old('department') === $dept->department_name ? 'selected' : '' }}>
                                        {{ $dept->department_name }}
                                    </option>
                                @empty
                                    <option value="Information Technology">Information Technology</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="flex justify-end pt-1">
                            <button type="submit"
                                class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                                Add Faculty
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Add Subject --}}
            <div class="bg-white rounded-xl shadow-sm border border-secondary p-6">
                <p class="text-sm font-semibold text-primary mb-4">Add New Subject</p>

                <form action="{{ route('admin.subject.store') }}" method="POST" class="space-y-3">
                    @csrf

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Subject Code</label>
                            <input type="text" name="subject_code" value="{{ old('subject_code') }}"
                                placeholder="e.g. CS101" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Subject Name</label>
                            <input type="text" name="subject_name" value="{{ old('subject_name') }}"
                                placeholder="Full subject name" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Assign Faculty</label>
                        <select name="faculty_id" required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            <option value="" disabled selected>Select faculty</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}"
                                    {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                            Add Subject
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- ── Faculty Table ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <p class="text-sm font-semibold text-primary">Faculty Records</p>
                    <p class="text-xs text-primary/50">Subject assignment list</p>
                </div>
                <input type="text" id="facultySearch" placeholder="Search faculty…"
                    class="px-4 py-2 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition w-64">
            </div>

            @if ($faculties->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="facultyTable">
                        <thead class="bg-secondary/50 border-b border-secondary">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    ID</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Name</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Email</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Department</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Subjects</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Added</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary" id="facultyBody">
                            @foreach ($faculties as $faculty)
                                <tr class="hover:bg-secondary/30 transition faculty-row">
                                    <td class="px-4 py-3 text-primary/60">{{ $faculty->id }}</td>
                                    <td class="px-4 py-3 font-medium text-primary faculty-name">{{ $faculty->name }}
                                    </td>
                                    <td class="px-4 py-3 text-primary/70 faculty-email">{{ $faculty->email }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="text-xs font-semibold px-2 py-1 rounded-full bg-secondary border border-secondary/80 text-primary faculty-dept">
                                            {{ $faculty->department }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        @if ($faculty->subjects->count() > 0)
                                            <details>
                                                <summary
                                                    class="text-xs font-semibold text-accent cursor-pointer select-none hover:underline">
                                                    {{ $faculty->subjects->count() }}
                                                    subject{{ $faculty->subjects->count() !== 1 ? 's' : '' }}
                                                </summary>
                                                <ul class="mt-2 space-y-2 text-xs text-primary/70">
                                                    @foreach ($faculty->subjects as $subject)
                                                        <li
                                                            class="border border-secondary rounded-md px-2 py-2 bg-secondary/30">
                                                            <span
                                                                class="font-semibold text-primary">{{ $subject->subject_code }}</span>
                                                            — {{ $subject->subject_name }}<br>
                                                            {{ $subject->class_date ? \Carbon\Carbon::parse($subject->class_date)->format('M d, Y') : 'No date' }}
                                                            ·
                                                            {{ $subject->class_time ?? 'TBA' }} ·
                                                            Room {{ $subject->room_number ?? 'TBA' }} ·
                                                            {{ $subject->class_type ?? 'TBA' }}

                                                            <button type="button"
                                                                class="open-edit-subject mt-1.5 block text-xs font-semibold text-accent hover:underline"
                                                                data-id="{{ $subject->id }}"
                                                                data-code="{{ $subject->subject_code }}"
                                                                data-name="{{ $subject->subject_name }}"
                                                                data-date="{{ $subject->class_date }}"
                                                                data-time="{{ $subject->class_time }}"
                                                                data-room="{{ $subject->room_number }}"
                                                                data-type="{{ $subject->class_type }}"
                                                                data-action="{{ route('admin.subject.update', $subject->id) }}">
                                                                Edit Subject →
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @else
                                            <span class="text-xs text-primary/40">None assigned</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-primary/60 whitespace-nowrap">
                                        {{ $faculty->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="noFacultyResult" class="hidden">
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-primary/40">No matching
                                    faculty found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center text-primary/40 text-sm">No faculty records found.</div>
            @endif
        </div>

        {{-- ── Subject Table ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary">
                <p class="text-sm font-semibold text-primary">Subject Records</p>
                <p class="text-xs text-primary/50">All assigned subjects</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-secondary/50 border-b border-secondary">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">Code
                            </th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                Subject Name</th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                Teachers</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-secondary">
                        @forelse ($subjects as $subject)
                            <tr class="hover:bg-secondary/30 transition">
                                <td class="px-4 py-3 font-semibold text-primary">{{ $subject->subject_code }}</td>
                                <td class="px-4 py-3 text-primary/80">{{ $subject->subject_name }}</td>
                                <td class="px-4 py-3 text-primary/70">
                                    @if ($subject->teachers->count() > 0)
                                        {{ $subject->teachers->pluck('name')->join(', ') }}
                                    @else
                                        <span class="text-primary/40">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-sm text-primary/40">No subjects
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         EDIT SUBJECT MODAL
    ══════════════════════════════════════════ --}}
    <div id="editSubjectModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-secondary overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-secondary bg-secondary/30">
                <p class="text-sm font-semibold text-primary">Edit Subject</p>
                <button type="button" id="closeEditSubjectModal"
                    class="w-7 h-7 flex items-center justify-center rounded-full text-primary/50 hover:bg-primary/10 hover:text-primary transition text-lg font-bold">
                    ×
                </button>
            </div>

            <div class="px-6 py-5">
                <form id="editSubjectForm" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Subject Code</label>
                            <input type="text" name="subject_code" id="editCode" required
                                class="w-full px-3 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Subject Name</label>
                            <input type="text" name="subject_name" id="editName" required
                                class="w-full px-3 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" id="cancelEditSubjectModal"
                            class="px-4 py-2 rounded-lg border border-secondary text-sm font-medium text-primary/70 hover:bg-secondary transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ── Faculty live search ──
            const searchInput = document.getElementById('facultySearch');
            const facultyRows = document.querySelectorAll('.faculty-row');
            const noResult = document.getElementById('noFacultyResult');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const q = this.value.toLowerCase().trim();
                    let visible = 0;
                    facultyRows.forEach(row => {
                        const match = row.innerText.toLowerCase().includes(q);
                        row.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });
                    if (noResult) noResult.classList.toggle('hidden', visible > 0);
                });
            }

            // ── Edit Subject modal ──
            const modal = document.getElementById('editSubjectModal');
            const form = document.getElementById('editSubjectForm');
            const closeBtn = document.getElementById('closeEditSubjectModal');
            const cancelBtn = document.getElementById('cancelEditSubjectModal');

            document.querySelectorAll('.open-edit-subject').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    form.action = this.dataset.action;
                    document.getElementById('editCode').value = this.dataset.code || '';
                    document.getElementById('editName').value = this.dataset.name || '';

                    modal.classList.remove('hidden');
                });
            });

            function closeModal() {
                modal.classList.add('hidden');
            }
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });
        });
    </script>

</x-layout>
