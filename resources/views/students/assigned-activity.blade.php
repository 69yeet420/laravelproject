<x-layout title="Assigned Activities">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Student</span>
            </div>
        </div>

        @php
            $classId = $class->id ?? null;
            $classQuery = $classId ? ['class_id' => $classId] : [];
        @endphp

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('student.dashboard') }}" icon="home">Home</x-nav-link>

            <x-nav-link href="{{ route('student.classroom', $classId) }}" icon="feed">Class Feed</x-nav-link>

            <x-nav-link href="{{ route('student.class-files', $classQuery) }}" icon="activity">Class Files</x-nav-link>

            <x-nav-link href="{{ route('student.assigned-activity', $classQuery) }}" icon="folder">Assigned
                Activities</x-nav-link>

            <x-nav-link href="{{ route('student.dashboard') }}" icon="calendar">Class Calendar</x-nav-link>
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
        $classSection = $class->section ?? 'TBA';
    @endphp

    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('student.classes') }}" class="hover:text-accent transition-colors">My Classes</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70">{{ $class->code ?? '' }}</span>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Assigned Activities</span>
        </h1>
    </div>

    <div class="px-6 pt-6">
        <h2 class="text-2xl font-bold text-accent/70">
            Assigned Activities
        </h2>
        <p class="mt-1 text-sm text-accent/60">
            Activities assigned by your teacher for this class.
        </p>
    </div>

    <div class="space-y-6 m-6">

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('student.assigned-activity', $classQuery) }}" id="filter-form">

            <input type="hidden" name="class_id" value="{{ $classId }}">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-4">

                <div class="flex flex-wrap items-center gap-4">

                    {{-- STATUS --}}
                    <div class="relative shadow-lg rounded-lg">
                        <select name="status" onchange="document.getElementById('filter-form').submit()"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                            <option value="">Status</option>
                            <option value="Active" {{ $currentStatus === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Scheduled" {{ $currentStatus === 'Scheduled' ? 'selected' : '' }}>Scheduled
                            </option>
                            <option value="Draft" {{ $currentStatus === 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Ended" {{ $currentStatus === 'Ended' ? 'selected' : '' }}>Ended</option>
                        </select>
                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    </div>

                    {{-- SORT --}}
                    <div class="relative shadow-lg rounded-lg">
                        <select name="sort" onchange="document.getElementById('filter-form').submit()"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                            <option value="">Sort by</option>
                            <option value="starts_at" {{ $currentSort === 'starts_at' ? 'selected' : '' }}>Start date
                            </option>
                            <option value="ends_at" {{ $currentSort === 'ends_at' ? 'selected' : '' }}>End date
                            </option>
                            <option value="title" {{ $currentSort === 'title' ? 'selected' : '' }}>Name</option>
                        </select>
                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <input type="search" name="search" value="{{ $currentSearch }}" placeholder="Search activities"
                        class="px-4 py-2 min-w-[12rem] rounded-md bg-white border border-gray-200 shadow-lg focus:border-accent focus:ring-accent sm:text-sm">
                    {{-- No "New activity" button for students --}}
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
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Questions</dt>
                                <dd class="mt-0.5 font-semibold">{{ $activity->questions_count }}</dd>
                            </div>
                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Duration</dt>
                                <dd class="mt-0.5 font-semibold">{{ $activity->duration_minutes }} min</dd>
                            </div>
                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Type</dt>
                                <dd class="mt-0.5 font-semibold capitalize">{{ $activity->activity_type }}</dd>
                            </div>
                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Passing</dt>
                                <dd class="mt-0.5 font-semibold">{{ $activity->passing_score }}%</dd>
                            </div>
                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Starts</dt>
                                <dd class="mt-0.5 font-semibold">{{ $activity->starts_at?->format('M j, Y') ?? '—' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-white/75 text-xs font-medium uppercase tracking-wide">Ends</dt>
                                <dd class="mt-0.5 font-semibold">{{ $activity->ends_at?->format('M j, Y') ?? '—' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Student-only footer: status label, no management actions --}}
                    <div class="px-5 py-3 bg-secondary/30 flex items-center justify-between gap-2">
                        @if ($activity->status === 'Active')
                            <span class="text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                Take Activity
                            </span>
                        @elseif ($activity->status === 'Ended')
                            <span class="text-xs font-semibold text-red-700 bg-red-100 px-3 py-1 rounded-full">
                                Closed
                            </span>
                        @elseif ($activity->status === 'Scheduled')
                            <span class="text-xs font-semibold text-blue-700 bg-blue-100 px-3 py-1 rounded-full">
                                Not yet open
                            </span>
                        @else
                            <span class="text-xs font-semibold text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                                Draft
                            </span>
                        @endif
                    </div>

                </article>

            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-16 text-primary/50">
                    <x-icons name="folder" class="w-12 h-12 mb-3 opacity-40" />
                    <p class="text-sm font-medium">No activities yet</p>
                    <p class="text-xs mt-1">Your teacher hasn't assigned any activities yet.</p>
                </div>
            @endforelse

        </div>
    </div>

</x-layout>
