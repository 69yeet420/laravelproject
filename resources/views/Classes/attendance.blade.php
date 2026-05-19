<x-layout title="Attendance">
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
            $classId = $class->id ?? request()->query('class_id');
            $classQuery = $classId ? ['class_id' => $classId] : [];

        @endphp

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>
            <x-nav-link href="{{ route('classes.index', $classQuery) }}" icon="feed">Class Feed</x-nav-link>
            <x-nav-link href="{{ route('classes.files', $classQuery) }}" icon="activity">Class Files</x-nav-link>
            <x-nav-link href="{{ route('classes.assigned-activity', $classQuery) }}" icon="folder">Assigned
                Activities</x-nav-link>
            <x-nav-link href="{{ route('classes.students', $classQuery) }}" icon="users">Students</x-nav-link>
            <x-nav-link href="{{ route('classes.attendance', ['schoolClass' => $classId]) }}" icon="attendance">
                Attendance
            </x-nav-link>

            <x-nav-link href="{{ route('teacher.grades.show', $classId) }}" icon="chart-bar">
                Grades
            </x-nav-link>
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="calendar">Class Calendar</x-nav-link>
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
            <span class="text-accent/70">{{ $class->name }} · {{ $class->section }}</span>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Attendance</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Track daily student attendance. Only today's column is editable.</p>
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

        @if (session('error'))
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                <x-icons name="exclamation" class="w-4 h-4 shrink-0" />
                {{ session('error') }}
            </div>
        @endif

        {{-- Controls row --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-accent/80">Attendance</h2>
                <p class="text-sm text-primary/60 mt-0.5">
                    {{ $class->name }} —
                    {{ $class->section }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- Month picker --}}
                <input type="month" value="{{ $selectedMonth }}"
                    onchange="window.location.href='{{ route('classes.attendance', ['schoolClass' => $class->id]) }}?month=' + this.value"
                    class="h-10 px-3 rounded-lg border border-secondary bg-white text-primary text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-accent/40" />

                {{-- Add make-up date --}}
                <form method="POST" action="{{ route('attendance.addDate', ['schoolClass' => $class->id]) }}"
                    class="flex items-center gap-2">
                    @csrf
                    <input type="date" name="meeting_date" required
                        class="h-10 px-3 rounded-lg border border-secondary bg-white text-primary text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-accent/40" />
                    <button type="submit"
                        class="h-10 px-4 rounded-lg border border-primary/30 bg-white text-primary text-sm font-medium hover:bg-primary/5 transition-colors shadow-sm whitespace-nowrap">
                        + Add Date
                    </button>
                </form>

                {{-- Save button (submits the attendance form) --}}
                <button type="submit" form="attendanceForm"
                    class="h-10 px-5 rounded-lg bg-primary text-white text-sm font-semibold hover:bg-primary/85 transition-colors shadow-sm">
                    Save
                </button>

                {{-- Print summary trigger --}}
                <button type="button" onclick="openPrintModal()"
                    class="h-10 px-4 rounded-lg border border-primary/30 bg-white text-primary text-sm font-medium hover:bg-primary/5 transition-colors shadow-sm">
                    Print Summary
                </button>
            </div>
        </div>

        {{-- Attendance table --}}
        <form id="attendanceForm" action="{{ route('attendance.store', ['schoolClass' => $class->id]) }}"
            method="POST">
            @csrf

            <div class="bg-white rounded-xl shadow-lg border border-secondary/30 overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-secondary/20">
                    <h3 class="text-sm font-semibold text-primary">
                        Attendance Schedule —
                        {{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('F Y') }}
                    </h3>
                    <span class="text-xs text-primary/50">
                        P = Present &nbsp;|&nbsp; A = Absent &nbsp;|&nbsp; L = Late &nbsp;|&nbsp; E = Excused
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="border-collapse" style="table-layout: fixed; width: auto; min-width: max-content;">
                        <thead>
                            <tr>
                                {{-- Sticky student name column header --}}
                                <th class="px-4 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider bg-secondary/10 border border-secondary/20 sticky left-0 z-10"
                                    style="width: 240px; min-width: 240px;">
                                    Student Name
                                </th>

                                @foreach ($dates as $dateItem)
                                    @php
                                        $date = $dateItem['date'];
                                        $isManual = $dateItem['type'] === 'manual';
                                    @endphp

                                    <th class="relative px-2 py-3 text-center text-xs font-semibold text-white bg-primary border border-primary/80"
                                        style="width: 72px; min-width: 72px;">

                                        {{-- Delete button for manual (make-up) dates --}}
                                        @if ($isManual)
                                            <button type="button"
                                                class="absolute top-0.5 right-1 text-white/70 hover:text-white text-xs font-bold leading-none"
                                                onclick="document.getElementById('deleteDateForm{{ $loop->index }}').submit();"
                                                title="Delete make-up date">×</button>
                                        @endif

                                        <div class="flex flex-col items-center leading-tight pt-1">
                                            <span class="text-[10px] opacity-80">
                                                {{ \Carbon\Carbon::parse($date)->format('D') }}
                                            </span>
                                            <strong class="text-sm">
                                                {{ \Carbon\Carbon::parse($date)->format('d') }}
                                            </strong>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-secondary/10">
                            @forelse ($students as $student)
                                <tr class="hover:bg-primary/5 transition-colors">
                                    <td class="px-4 py-3 text-sm font-semibold text-primary bg-white border-r border-secondary/20 sticky left-0 z-10 truncate"
                                        style="width: 240px; min-width: 240px; max-width: 240px;"
                                        title="{{ $student->name }}">
                                        {{ $student->name }}
                                    </td>

                                    @foreach ($dates as $dateItem)
                                        @php
                                            $date = $dateItem['date'];
                                            $key = $student->id . '_' . $date;
                                            $status = $records[$key]->status ?? '';
                                            $isToday = \Carbon\Carbon::parse($date)->isToday();
                                        @endphp

                                        <td class="p-1.5 text-center border border-secondary/10"
                                            style="width: 72px; min-width: 72px;">

                                            <button type="button"
                                                class="attendance-cell w-11 h-9 rounded-lg text-xs font-bold border transition-transform
                                                    {{ $status === 'P' ? 'bg-green-100 text-green-800 border-green-200' : '' }}
                                                    {{ $status === 'A' ? 'bg-primary text-white border-primary' : '' }}
                                                    {{ $status === 'L' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : '' }}
                                                    {{ $status === 'E' ? 'bg-accent text-white border-accent' : '' }}
                                                    {{ !$status ? 'bg-accent/30 text-transparent border-secondary' : '' }}
                                                    {{ !$isToday ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105 cursor-pointer' }}"
                                                data-status="{{ $status }}" {{ !$isToday ? 'disabled' : '' }}
                                                title="{{ !$isToday ? 'Attendance for this date is locked.' : 'Click to cycle: P → A → L → E' }}">
                                                {{ $status ?: '·' }}
                                            </button>

                                            <input type="hidden"
                                                name="attendance[{{ $student->id }}][{{ $date }}]"
                                                value="{{ $status }}" />
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($dates) + 1 }}"
                                        class="px-6 py-12 text-center text-sm text-primary/50">
                                        No students enrolled in this class yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

        {{-- Hidden delete-date forms (one per manual date) --}}
        @foreach ($dates as $dateItem)
            @if ($dateItem['type'] === 'manual')
                <form id="deleteDateForm{{ $loop->index }}"
                    action="{{ route('attendance.deleteDate', ['schoolClass' => $class->id, 'date' => $dateItem['date']]) }}"
                    method="POST" class="hidden" onsubmit="return confirm('Delete this make-up class date?');">
                    @csrf
                </form>
            @endif
        @endforeach

    </div>

    {{-- Print Summary Modal --}}
    <div id="printModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closePrintModal()">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3 pb-3 border-b border-secondary/30">
                <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <x-icons name="document" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary">Print Attendance Summary</h3>
                    <p class="text-xs text-primary/50">Choose a date range to generate the report.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('attendance.printSummary', ['schoolClass' => $class->id]) }}"
                target="_blank" class="space-y-4">

                <div>
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                        From Date
                    </label>
                    <input type="date" name="from_date" required
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                        To Date
                    </label>
                    <input type="date" name="to_date" required
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm" />
                </div>

                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="closePrintModal()"
                        class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 text-sm font-medium transition-colors shadow-sm">
                        Generate PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Cycle statuses on click: '' → P → A → L → E → ''
        const statuses = ['', 'P', 'A', 'L', 'E'];
        const statusClasses = {
            'P': 'bg-green-100 text-green-800 border-green-200',
            'A': 'bg-primary text-white border-primary',
            'L': 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'E': 'bg-accent text-white border-accent',
            '': 'bg-secondary/40 text-transparent border-secondary',
        };

        document.querySelectorAll('.attendance-cell:not([disabled])').forEach(btn => {
            btn.addEventListener('click', function() {
                const current = this.dataset.status;
                const next = statuses[(statuses.indexOf(current) + 1) % statuses.length];

                // Update state
                this.dataset.status = next;
                this.textContent = next || '·';

                // Swap colour classes
                Object.values(statusClasses).forEach(cls => cls.split(' ').forEach(c => this.classList
                    .remove(c)));
                statusClasses[next].split(' ').forEach(c => this.classList.add(c));

                // Update hidden input
                this.parentElement.querySelector('input[type="hidden"]').value = next;
            });
        });

        function openPrintModal() {
            document.getElementById('printModal').classList.replace('hidden', 'flex');
        }

        function closePrintModal() {
            document.getElementById('printModal').classList.replace('flex', 'hidden');
        }
    </script>

</x-layout>
