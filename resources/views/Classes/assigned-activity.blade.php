<x-layout title="Assigned activities">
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
            $classId = $schoolClass->id ?? request()->query('class_id');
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

    @php
        $classSection = $classSection ?? 'TBA';
    @endphp

    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('faculty.classes') }}" class="hover:text-accent transition-colors">
                Classes
            </a>

            <span class="text-accent">/</span>

            @if ($classSection)
                <span class="text-accent/70">{{ $classSection }}</span>
            @else
                <span class="text-accent/70">Section</span>
            @endif

            <span class="text-accent">/</span>

            <span class="text-accent/70 font-medium">
                Assigned activities
            </span>
        </h1>
    </div>

    <div class="px-6 pt-6">
        <h2 class="text-2xl font-bold text-accent/70">
            Assigned activities
        </h2>

        <p class="mt-1 text-sm text-accent/60">
            Activities you assigned here are visible to students to take.
        </p>
    </div>

    <div class="space-y-6 m-6">

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('classes.assigned-activity', $classQuery) }}" x-data="{}"
            id="filter-form">

            <input type="hidden" name="class_id" value="{{ $classId }}">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-4">

                <div class="flex flex-wrap items-center gap-4">

                    {{-- STATUS --}}
                    <div class="relative shadow-lg rounded-lg">

                        <select name="status" onchange="document.getElementById('filter-form').submit()"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">

                            <option value="">Status</option>

                            <option value="Active" {{ $currentStatus === 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Scheduled" {{ $currentStatus === 'Scheduled' ? 'selected' : '' }}>
                                Scheduled
                            </option>

                            <option value="Draft" {{ $currentStatus === 'Draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="Ended" {{ $currentStatus === 'Ended' ? 'selected' : '' }}>
                                Ended
                            </option>
                        </select>

                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    </div>

                    {{-- SORT --}}
                    <div class="relative shadow-lg rounded-lg">

                        <select name="sort" onchange="document.getElementById('filter-form').submit()"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">

                            <option value="">Sort by</option>

                            <option value="starts_at" {{ $currentSort === 'starts_at' ? 'selected' : '' }}>
                                Start date
                            </option>

                            <option value="ends_at" {{ $currentSort === 'ends_at' ? 'selected' : '' }}>
                                End date
                            </option>

                            <option value="title" {{ $currentSort === 'title' ? 'selected' : '' }}>
                                Name
                            </option>
                        </select>

                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-4">

                    <input type="search" name="search" value="{{ $currentSearch }}" placeholder="Search activities"
                        class="px-4 py-2 min-w-[12rem] rounded-md bg-white border border-gray-200 shadow-lg focus:border-accent focus:ring-accent sm:text-sm">

                    @if (auth()->user()->isTeacher())
                        <a href="{{ route('classes.new-activity', $classQuery) }}"
                            class="inline-flex items-center justify-center px-4 py-2 w-50 text-white bg-primary rounded-md hover:bg-primary/80 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">

                            New activity

                        </a>
                    @endif

                </div>
            </div>
        </form>

        {{-- ACTIVITY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            @forelse ($assignedActivities as $activity)
                @php

                    $statusColors = [
                        'Active' => 'bg-green-500/25 text-white border-green-300/30',
                        'Scheduled' => 'bg-blue-500/25 text-white border-blue-300/30',
                        'Draft' => 'bg-gray-500/25 text-white border-gray-300/30',
                        'Ended' => 'bg-red-500/25 text-white border-red-300/30',
                    ];

                    $statusClass = $statusColors[$activity->status] ?? 'bg-white/25 text-white border-white/30';

                    $activityEnded = $activity->ends_at && now()->gt($activity->ends_at);

                @endphp

                <article
                    class="rounded-xl shadow-lg border border-secondary overflow-hidden flex flex-col hover:shadow-xl hover:scale-[1.02] transition-all duration-200">

                    <div
                        class="flex-1 p-5 text-white bg-linear-to-br min-h-[220px] from-primary/60 via-accent/40 to-secondary/90">

                        <div class="flex items-start justify-between gap-3">

                            <h3 class="text-lg font-bold leading-snug text-white drop-shadow-sm">
                                {{ $activity->title }}
                            </h3>

                            <div
                                class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center shrink-0 backdrop-blur-sm">

                                <x-icons name="activity" class="w-5 h-5 text-white" />

                            </div>
                        </div>

                        <span
                            class="mt-3 inline-flex self-start px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wide border {{ $statusClass }}">

                            {{ $activity->status ?? 'Draft' }}

                        </span>

                        <dl class="mt-4 grid grid-cols-2 gap-x-3 gap-y-3 text-sm">

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Questions
                                </dt>

                                <dd class="mt-0.5 font-semibold">
                                    {{ $activity->questions_count }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Duration
                                </dt>

                                <dd class="mt-0.5 font-semibold">
                                    {{ $activity->duration_minutes }} min
                                </dd>
                            </div>

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Type
                                </dt>

                                <dd class="mt-0.5 font-semibold capitalize">
                                    {{ $activity->activity_type }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Passing
                                </dt>

                                <dd class="mt-0.5 font-semibold">
                                    {{ $activity->passing_score }}%
                                </dd>
                            </div>

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Starts
                                </dt>

                                <dd class="mt-0.5 font-semibold">
                                    {{ $activity->starts_at?->format('M j, Y') ?? '—' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">
                                    Ends
                                </dt>

                                <dd class="mt-0.5 font-semibold">
                                    {{ $activity->ends_at?->format('M j, Y') ?? '—' }}
                                </dd>
                            </div>

                        </dl>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="grid grid-cols-2 bg-secondary/30">

                        {{-- RESCHEDULE --}}
                        <button type="button"
                            onclick="openRescheduleModal(
                                {{ $activity->id }},
                                '{{ $activity->starts_at?->format('Y-m-d\TH:i') }}',
                                '{{ $activity->ends_at?->format('Y-m-d\TH:i') }}'
                            )"
                            class="flex items-center justify-center gap-2 py-3 px-2 bg-white text-primary text-xs sm:text-sm font-medium hover:bg-secondary/40 border-r border-b border-secondary/50 transition-colors">

                            <x-icons name="reschedule" class="w-4 h-4 shrink-0" />

                            Reschedule

                        </button>

                        {{-- DELETE --}}
                        <button type="button" onclick="openCancelModal({{ $activity->id }})"
                            class="flex items-center justify-center gap-2 py-3 px-2 bg-white text-primary text-xs sm:text-sm font-medium hover:bg-secondary/40 border-b border-secondary/50 transition-colors">

                            <x-icons name="cancel" class="w-4 h-4 shrink-0" />

                            Cancel

                        </button>

                        {{-- EXPORT --}}
                        <a href="{{ route('classes.activity.export', $activity->id) }}"
                            class="flex items-center justify-center gap-2 py-3 px-2 bg-white text-primary text-xs sm:text-sm font-medium hover:bg-secondary/40 border-r border-secondary/50 transition-colors">

                            <x-icons name="export" class="w-4 h-4 shrink-0" />

                            Export

                        </a>

                        {{-- ANALYTICS --}}
                        @if ($activityEnded)
                            <a href="{{ route('classes.activity.analytics', $activity->id) }}"
                                class="flex items-center justify-center gap-2 py-3 px-2 bg-white text-primary text-xs sm:text-sm font-medium hover:bg-secondary/40 transition-colors">

                                <x-icons name="chart-bar" class="w-4 h-4 shrink-0" />

                                Analytics

                            </a>
                        @else
                            <button type="button" onclick="openAnalyticsLockedModal()"
                                class="flex items-center justify-center gap-2 py-3 px-2 bg-gray-100 text-gray-400 text-xs sm:text-sm font-medium cursor-not-allowed transition-colors">

                                <x-icons name="chart-bar" class="w-4 h-4 shrink-0" />

                                Analytics

                            </button>
                        @endif

                    </div>
                </article>

            @empty

                <div class="col-span-full flex flex-col items-center justify-center py-16 text-primary/50">

                    <x-icons name="folder" class="w-12 h-12 mb-3 opacity-40" />

                    <p class="text-sm font-medium">
                        No activities yet
                    </p>

                    <p class="text-xs mt-1">
                        Click <span class="font-semibold">New activity</span> to get started.
                    </p>

                </div>
            @endforelse

        </div>
    </div>

    {{-- RESCHEDULE MODAL --}}
    <div id="reschedule-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">

        <div class="absolute inset-0 bg-black/50" onclick="closeRescheduleModal()"></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md p-6 space-y-4">

            <h3 class="text-lg font-semibold text-primary">
                Reschedule Activity
            </h3>

            <form id="reschedule-form" method="POST" class="space-y-4">

                @csrf
                @method('PATCH')

                <div>

                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">

                        Starts at

                    </label>

                    <input type="datetime-local" name="starts_at" id="reschedule-starts-at"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                </div>

                <div>

                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">

                        Ends at

                    </label>

                    <input type="datetime-local" name="ends_at" id="reschedule-ends-at"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                </div>

                <div class="flex justify-end gap-3 pt-2">

                    <button type="button" onclick="closeRescheduleModal()"
                        class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 transition-colors text-sm font-medium">

                        Cancel

                    </button>

                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 transition-colors text-sm font-medium">

                        Save schedule

                    </button>

                </div>
            </form>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div id="cancel-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">

        <div class="absolute inset-0 bg-black/50" onclick="closeCancelModal()"></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6 space-y-4">

            <h3 class="text-lg font-semibold text-primary">
                Delete Activity
            </h3>

            <p class="text-sm text-primary/70">
                This will permanently delete the activity and all its questions.
                This cannot be undone.
            </p>

            <form id="cancel-form" method="POST" class="flex justify-end gap-3 pt-2">

                @csrf
                @method('DELETE')

                <button type="button" onclick="closeCancelModal()"
                    class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 transition-colors text-sm font-medium">

                    Go back

                </button>

                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors text-sm font-medium">

                    Delete

                </button>

            </form>
        </div>
    </div>

    {{-- ANALYTICS LOCKED MODAL --}}
    <div id="analytics-locked-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">

        <div class="absolute inset-0 bg-black/50" onclick="closeAnalyticsLockedModal()"></div>

        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6 space-y-4">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">

                    <x-icons name="chart-bar" class="w-5 h-5 text-yellow-600" />

                </div>

                <h3 class="text-lg font-semibold text-primary">
                    Analytics Locked
                </h3>

            </div>

            <p class="text-sm text-primary/70 leading-relaxed">
                Analytics will only become available after the activity has ended.
            </p>

            <div class="flex justify-end pt-2">

                <button type="button" onclick="closeAnalyticsLockedModal()"
                    class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 transition-colors text-sm font-medium">

                    Okay

                </button>

            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        const rescheduleBase =
            '{{ route('classes.activity.reschedule', ['activity' => '__ID__']) }}';

        const destroyBase =
            '{{ route('classes.activity.destroy', ['activity' => '__ID__']) }}';

        function openRescheduleModal(id, startsAt, endsAt) {

            document.getElementById('reschedule-form').action =
                rescheduleBase.replace('__ID__', id);

            document.getElementById('reschedule-starts-at').value =
                startsAt ?? '';

            document.getElementById('reschedule-ends-at').value =
                endsAt ?? '';

            document.getElementById('reschedule-modal')
                .classList.remove('hidden');
        }

        function closeRescheduleModal() {

            document.getElementById('reschedule-modal')
                .classList.add('hidden');
        }

        function openCancelModal(id) {

            document.getElementById('cancel-form').action =
                destroyBase.replace('__ID__', id);

            document.getElementById('cancel-modal')
                .classList.remove('hidden');
        }

        function closeCancelModal() {

            document.getElementById('cancel-modal')
                .classList.add('hidden');
        }

        function openAnalyticsLockedModal() {

            document.getElementById('analytics-locked-modal')
                .classList.remove('hidden');
        }

        function closeAnalyticsLockedModal() {

            document.getElementById('analytics-locked-modal')
                .classList.add('hidden');
        }
    </script>

</x-layout>
