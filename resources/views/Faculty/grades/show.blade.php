<x-layout title="Grades — {{ $class->code }}">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Faculty</span>
            </div>
        </div>

        @php
            $classId = $class->id ?? null;
            $classQuery = $classId ? ['class_id' => $classId] : [];
        @endphp

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>

            <x-nav-link href="{{ route('classes.index', $classQuery) }}" icon="feed">
                Class Feed
            </x-nav-link>

            <x-nav-link href="{{ route('classes.files', $classQuery) }}" icon="activity">
                Class files
            </x-nav-link>

            <x-nav-link href="{{ route('classes.assigned-activity', $classQuery) }}" icon="folder">
                Assigned Activities
            </x-nav-link>

            <x-nav-link href="{{ route('classes.students', $classQuery) }}" icon="users">
                Students
            </x-nav-link>

            <x-nav-link href="{{ route('classes.attendance', ['schoolClass' => $classId]) }}" icon="attendance">
                Attendance
            </x-nav-link>

            <x-nav-link href="{{ route('teacher.grades.show', $classId) }}" icon="chart-bar">
                Grades
            </x-nav-link>

            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="calendar">
                Class Calendar
            </x-nav-link>
        </nav>

        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('faculty.classes') }}" class="hover:text-accent transition-colors">Classes</a>
            <span class="text-accent">/</span>
            <a href="{{ route('classes.index', ['class_id' => $class->id]) }}"
                class="hover:text-accent transition-colors">{{ $class->code }}</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Grades</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">
            {{ $class->section }} &middot;
            S.Y. {{ str_replace('-', '–', $class->school_year) }} &middot;
            {{ $class->semester === '1st' ? '1st Semester' : ($class->semester === '2nd' ? '2nd Semester' : 'Summer') }}
        </p>
    </div>

    <div class="px-6 py-6 space-y-6">

        {{-- Flash messages --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <x-icons name="check-circle" class="w-4 h-4 shrink-0" />
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                <x-icons name="exclamation" class="w-4 h-4 shrink-0" />
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Header + Download buttons --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-accent/80">{{ $class->code }} — {{ $class->name }}</h2>
                <p class="text-sm text-primary/60 mt-0.5">Student Grade List</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('teacher.grades.downloadList', $class->id) }}"
                    class="h-10 px-4 inline-flex items-center gap-2 rounded-lg border border-primary/30 bg-white text-primary text-sm font-medium hover:bg-primary/5 transition-colors shadow-sm">
                    <x-icons name="download" class="w-4 h-4" /> Download List
                </a>
                <a href="{{ route('teacher.grades.downloadTemplate', $class->id) }}"
                    class="h-10 px-4 inline-flex items-center gap-2 rounded-lg border border-secondary bg-white text-primary text-sm font-medium hover:bg-secondary transition-colors shadow-sm">
                    <x-icons name="document" class="w-4 h-4" /> Download Template
                </a>
            </div>
        </div>

        {{-- Info banner --}}
        <div
            class="flex items-start gap-3 rounded-lg border border-accent/20 bg-accent/5 px-4 py-3 text-sm text-accent/80">
            <x-icons name="exclamation" class="w-4 h-4 shrink-0 mt-0.5" />
            Grade encoding period is open. Download the template, fill in the grades, then upload per term using the
            buttons in each column header.
        </div>

        {{-- Grade Table --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 border-b border-secondary/20">
                <div>
                    <h3 class="text-sm font-semibold text-primary">Grade Sheet — {{ $class->code }} ·
                        {{ $class->section }}</h3>
                    <p class="text-xs text-primary/50 mt-0.5">Upload grades per term. Avg = weighted average; Equiv =
                        grade equivalent.</p>
                </div>
                <div class="relative">
                    <input type="text" id="gradeSearch" placeholder="Search student name or ID…"
                        oninput="filterGrades()"
                        class="h-9 pl-3 pr-4 rounded-lg border border-secondary bg-gray-50 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-accent/40 w-56" />
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse" style="min-width: 900px;">
                    <thead>
                        {{-- Row 1: Term group headers --}}
                        <tr class="bg-primary text-white">
                            <th rowspan="3"
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide border border-primary/80 w-10">
                                #</th>
                            <th rowspan="3"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide border border-primary/80 w-28">
                                Student ID</th>
                            <th rowspan="3"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide border border-primary/80">
                                Name</th>

                            @foreach (['prelims', 'midterms', 'finals'] as $term)
                                <th colspan="2"
                                    class="px-4 py-2 text-center text-xs font-semibold uppercase tracking-wide border border-primary/80">
                                    {{ ucfirst($term) }}
                                </th>
                            @endforeach

                            <th rowspan="3"
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide border border-primary/80 w-24">
                                Final Grade</th>
                            <th rowspan="3"
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide border border-primary/80 w-24">
                                Final Equiv</th>
                            <th rowspan="3"
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide border border-primary/80 w-24">
                                Remarks</th>
                        </tr>

                        {{-- Row 2: Upload/status action buttons per term --}}
                        <tr class="bg-primary/80 text-white">
                            @foreach (['prelims', 'midterms', 'finals'] as $term)
                                @php $upload = $uploads[$term] ?? null; @endphp
                                <th colspan="2" class="px-3 py-2 text-center border border-primary/70">
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                        @if (!$upload)
                                            {{-- No upload yet --}}
                                            <button type="button" onclick="openUploadModal('{{ $term }}')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white/20 hover:bg-white/30 text-white text-[11px] font-semibold transition-colors border border-white/30">
                                                ↑ Upload
                                            </button>
                                        @elseif ($upload->status === 'uploaded')
                                            {{-- Uploaded, not yet submitted --}}
                                            <button type="button" onclick="openUploadModal('{{ $term }}')"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-white/15 hover:bg-white/25 text-white text-[11px] font-medium border border-white/20 transition-colors">
                                                ↑ Re-upload
                                            </button>
                                            <button type="button" onclick="openSubmitModal('{{ $term }}')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-green-400/80 hover:bg-green-400 text-white text-[11px] font-semibold transition-colors">
                                                ✓ Submit
                                            </button>
                                        @elseif ($upload->status === 'submitted')
                                            {{-- Awaiting admin approval --}}
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-yellow-300/20 text-yellow-200 text-[11px] font-semibold border border-yellow-300/30">
                                                ⏳ Pending
                                            </span>
                                        @elseif ($upload->status === 'approved')
                                            {{-- Approved --}}
                                            <button type="button" onclick="openHistoryModal('{{ $term }}')"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-white/15 text-white text-[11px] font-medium border border-white/20 hover:bg-white/25 transition-colors">
                                                History
                                            </button>
                                            @if (isset($editApprovedStatus[$term]) && $editApprovedStatus[$term])
                                                <button type="button"
                                                    onclick="openUploadModal('{{ $term }}')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white/20 hover:bg-white/30 text-white text-[11px] font-semibold border border-white/30 transition-colors">
                                                    ↑ Re-upload
                                                </button>
                                            @elseif ($editRequests[$term] ?? false)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-yellow-300/20 text-yellow-200 text-[11px] font-semibold border border-yellow-300/30">
                                                    ⏳ Edit Req. Pending
                                                </span>
                                            @else
                                                <button type="button"
                                                    onclick="openEditReqModal('{{ $term }}')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-accent/70 hover:bg-accent text-white text-[11px] font-semibold transition-colors">
                                                    Edit Request
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </th>
                            @endforeach
                        </tr>

                        {{-- Row 3: Avg / Equiv sub-headers --}}
                        <tr class="bg-secondary/50 text-primary">
                            @foreach (['prelims', 'midterms', 'finals'] as $term)
                                <th
                                    class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide border border-secondary/40">
                                    Avg</th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide border border-secondary/40">
                                    Equiv</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody id="gradeTableBody" class="divide-y divide-secondary/20">
                        @if (empty($students))
                            <tr>
                                <td colspan="12" class="px-6 py-14 text-center">
                                    <div class="flex flex-col items-center gap-3 text-primary/40">
                                        <x-icons name="document" class="w-10 h-10 opacity-40" />
                                        <p class="text-sm font-medium">No grades uploaded yet.</p>
                                        <p class="text-xs text-primary/30">Download the template, fill in grades, then
                                            upload using the buttons above each term column.</p>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach ($students as $i => $s)
                                <tr class="hover:bg-primary/5 transition-colors">
                                    <td
                                        class="px-4 py-3 text-center text-xs text-primary/40 border-r border-secondary/10">
                                        {{ $i + 1 }}</td>
                                    <td
                                        class="px-4 py-3 text-sm font-medium text-primary border-r border-secondary/10">
                                        {{ $s['id'] }}</td>
                                    <td class="px-4 py-3 text-sm text-primary border-r border-secondary/10">
                                        {{ $s['name'] }}</td>

                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['prelims_avg'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['prelims_equiv'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['midterms_avg'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['midterms_equiv'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['finals_avg'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['finals_equiv'] ?? '—' }}</td>

                                    <td
                                        class="px-3 py-3 text-center font-bold text-accent border-r border-secondary/10">
                                        {{ $s['final_grade'] ?? '—' }}</td>
                                    <td
                                        class="px-3 py-3 text-center text-sm text-primary/80 border-r border-secondary/10">
                                        {{ $s['final_equiv'] ?? '—' }}</td>
                                    <td class="px-3 py-3 text-center">
                                        @php $r = $s['remarks'] ?? ''; @endphp
                                        @if ($r === 'Passed')
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Passed</span>
                                        @elseif ($r === 'Failed')
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-semibold">Failed</span>
                                        @else
                                            <span class="text-primary/30 text-sm">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            {{-- Legend --}}
            <div
                class="flex flex-wrap items-center gap-4 px-5 py-3 border-t border-secondary/20 bg-secondary/10 text-xs text-primary/60">
                <span class="font-semibold text-primary/70">Legend:</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-primary/80 text-white text-[10px] font-semibold">↑
                        Upload</span> No file yet
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-green-400/80 text-white text-[10px] font-semibold">✓
                        Submit</span> Uploaded, ready to submit
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span
                        class="px-2 py-0.5 rounded bg-yellow-300/20 text-yellow-700 border border-yellow-300/50 text-[10px] font-semibold">⏳
                        Pending</span> Awaiting admin approval
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-accent/70 text-white text-[10px] font-semibold">Edit
                        Request</span> Grades approved — request to edit
                </span>
            </div>
        </div>

    </div>

    {{-- ── UPLOAD MODAL ─────────────────────────────────────────── --}}
    <div id="uploadModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('uploadModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3 pb-3 border-b border-secondary/30">
                <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <x-icons name="document" class="w-5 h-5" />
                </div>
                <div>
                    <h3 id="uploadTitle" class="text-base font-semibold text-primary">Upload Grades</h3>
                    <p class="text-xs text-primary/50">{{ $class->code }} · {{ $class->section }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('teacher.grades.upload', $class->id) }}"
                enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="term" id="uploadTerm" />

                {{-- Drop zone --}}
                <div id="uploadZone" onclick="document.getElementById('fileInput').click()"
                    class="flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-secondary bg-gray-50 px-4 py-8 cursor-pointer hover:border-accent/40 hover:bg-accent/5 transition-colors">
                    <x-icons name="document" class="w-8 h-8 text-primary/30" />
                    <p id="uploadZoneText" class="text-sm text-primary/60 font-medium">Click to select .xlsx file</p>
                    <p class="text-xs text-primary/30">.xlsx files only &middot; max 10 MB</p>
                </div>
                <input type="file" id="fileInput" name="file" accept=".xlsx" class="hidden"
                    onchange="handleFileSelect(event)" />

                <div>
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                        Confirm your password to upload
                    </label>
                    <input type="password" name="password" placeholder="Enter your password"
                        autocomplete="current-password"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm" />
                </div>

                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="closeModal('uploadModal')"
                        class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 text-sm font-medium transition-colors shadow-sm">Upload</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── SUBMIT MODAL ─────────────────────────────────────────── --}}
    <div id="submitModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('submitModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3 pb-3 border-b border-secondary/30">
                <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center text-green-700">
                    <x-icons name="check-circle" class="w-5 h-5" />
                </div>
                <div>
                    <h3 id="submitTitle" class="text-base font-semibold text-primary">Submit Grades</h3>
                    <p class="text-xs text-primary/50">Send grades to the admin for review and approval.</p>
                </div>
            </div>
            <div
                class="flex items-start gap-3 rounded-lg border border-accent/20 bg-accent/5 px-4 py-3 text-sm text-accent/80">
                <x-icons name="exclamation" class="w-4 h-4 shrink-0 mt-0.5" />
                Once submitted, grades will be locked until the admin approves them. Make sure all grades are correct
                before submitting.
            </div>
            <form method="POST" action="{{ route('teacher.grades.submit', $class->id) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="term" id="submitTerm" />
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="closeModal('submitModal')"
                        class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-medium transition-colors shadow-sm">Confirm
                        Submit</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── FILE HISTORY MODAL ───────────────────────────────────── --}}
    <div id="historyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('historyModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3 pb-3 border-b border-secondary/30">
                <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <x-icons name="clock" class="w-5 h-5" />
                </div>
                <div>
                    <h3 id="historyTitle" class="text-base font-semibold text-primary">File History</h3>
                    <p class="text-xs text-primary/50">{{ $class->code }} · {{ $class->section }}</p>
                </div>
            </div>
            <ul id="historyList" class="space-y-2 max-h-60 overflow-y-auto">
                <li class="text-sm text-primary/40">Loading…</li>
            </ul>
            <button type="button" onclick="closeModal('historyModal')"
                class="w-full px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Close</button>
        </div>
    </div>

    {{-- ── EDIT REQUEST MODAL ───────────────────────────────────── --}}
    <div id="editReqModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('editReqModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3 pb-3 border-b border-secondary/30">
                <div class="w-9 h-9 rounded-lg bg-accent/10 flex items-center justify-center text-accent">
                    <x-icons name="edit" class="w-5 h-5" />
                </div>
                <div>
                    <h3 id="editReqTitle" class="text-base font-semibold text-primary">Edit Request</h3>
                    <p class="text-xs text-primary/50">This will notify the admin to unlock grade editing for this
                        term.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('teacher.grades.editRequest', $class->id) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="term" id="editReqTerm" />
                <div>
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                        Reason for edit request
                    </label>
                    <textarea name="reason" rows="4" placeholder="e.g. Incorrect grade entered for a student…"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm resize-y"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="closeModal('editReqModal')"
                        class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 text-sm font-medium transition-colors shadow-sm">Submit
                        Request</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ── Modal helpers ──────────────────────────────────────────
        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        // ── Upload modal ───────────────────────────────────────────
        function openUploadModal(term) {
            const label = term.charAt(0).toUpperCase() + term.slice(1);
            document.getElementById('uploadTitle').textContent = 'Upload Grades — ' + label;
            document.getElementById('uploadTerm').value = term;
            document.getElementById('uploadZoneText').textContent = 'Click to select .xlsx file';
            document.getElementById('fileInput').value = '';
            openModal('uploadModal');
        }

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            document.getElementById('uploadZoneText').textContent = '✓ ' + file.name;
        }

        // ── Submit modal ───────────────────────────────────────────
        function openSubmitModal(term) {
            const label = term.charAt(0).toUpperCase() + term.slice(1);
            document.getElementById('submitTitle').textContent = 'Submit ' + label + ' Grades';
            document.getElementById('submitTerm').value = term;
            openModal('submitModal');
        }

        // ── File history modal ─────────────────────────────────────
        function openHistoryModal(term) {
            const label = term.charAt(0).toUpperCase() + term.slice(1);
            document.getElementById('historyTitle').textContent = 'File History — ' + label;
            document.getElementById('historyList').innerHTML = '<li class="text-sm text-primary/40">Loading…</li>';
            openModal('historyModal');

            const url = '{{ route('teacher.grades.fileHistory', [$class->id, '__TERM__']) }}'
                .replace('__TERM__', term);

            fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('historyList');
                    if (!data.length) {
                        list.innerHTML = '<li class="text-sm text-primary/40">No uploads yet for this term.</li>';
                        return;
                    }
                    const statusColor = {
                        uploaded: 'bg-secondary text-primary',
                        submitted: 'bg-blue-100 text-blue-700',
                        approved: 'bg-green-100 text-green-700',
                    };
                    list.innerHTML = data.map(u => `
                    <li class="flex items-center justify-between gap-3 rounded-lg border border-secondary bg-gray-50 px-3 py-2">
                        <span class="text-sm text-primary truncate">${u.original_filename}</span>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold ${statusColor[u.status] || 'bg-secondary text-primary'}">
                                ${u.status.charAt(0).toUpperCase() + u.status.slice(1)}
                            </span>
                            <span class="text-xs text-primary/40">
                                ${new Date(u.created_at).toLocaleDateString('en-PH', {month:'short', day:'numeric', year:'numeric'})}
                            </span>
                        </div>
                    </li>`).join('');
                })
                .catch(() => {
                    document.getElementById('historyList').innerHTML =
                        '<li class="text-sm text-red-500">Error loading history.</li>';
                });
        }

        // ── Edit request modal ─────────────────────────────────────
        function openEditReqModal(term) {
            const label = term.charAt(0).toUpperCase() + term.slice(1);
            document.getElementById('editReqTitle').textContent = 'Edit Request — ' + label;
            document.getElementById('editReqTerm').value = term;
            openModal('editReqModal');
        }

        // ── Grade search ───────────────────────────────────────────
        function filterGrades() {
            const q = document.getElementById('gradeSearch').value.toLowerCase();
            document.querySelectorAll('#gradeTableBody tr').forEach(row => {
                if (row.cells.length < 3) return;
                const id = row.cells[1]?.textContent.toLowerCase() || '';
                const name = row.cells[2]?.textContent.toLowerCase() || '';
                row.style.display = (!q || id.includes(q) || name.includes(q)) ? '' : 'none';
            });
        }

        // ── Auto-open modals on validation errors ──────────────────
        @if ($errors->has('file') || $errors->has('password'))
            openModal('uploadModal');
        @endif
        @if ($errors->has('reason'))
            openModal('editReqModal');
        @endif
    </script>

</x-layout>
