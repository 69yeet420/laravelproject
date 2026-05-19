<x-layout title="My Classes">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Student</span>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-md font-semibold text-accent mb-4">Dashboard Menu</h3>

            <x-nav-link href="{{ route('student.dashboard') }}" icon="home">Home</x-nav-link>
            <x-nav-link href="{{ route('student.classes') }}" icon="classes">My Classes</x-nav-link>

            <h3 class="text-md font-semibold text-accent mt-8 mb-4">Information Menu</h3>

            <x-nav-link href="{{ route('student.grades') }}" icon="chart-bar">Grades</x-nav-link>
            <x-nav-link href="{{ route('student.schedule') }}" icon="calendar">Schedule</x-nav-link>
        </nav>

        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    {{-- Breadcrumb Bar --}}
    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <span class="text-accent/70 font-medium">My Classes</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Browse all the classes you are currently enrolled in.</p>
    </div>

    <div class="space-y-6 m-6">

        {{-- Filters & Search --}}
        <form method="get" action="{{ route('student.classes') }}" class="flex flex-col gap-4 mb-4">
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="relative shadow-lg rounded-lg">
                        <select name="school_year"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                            <option value="">All School Years</option>
                            @foreach ($schoolYears ?? [] as $year)
                                <option value="{{ $year }}" @selected(request('school_year') == $year)>{{ $year }}
                                </option>
                            @endforeach
                        </select>
                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-3 pointer-events-none" />
                    </div>

                    <div class="relative shadow-lg rounded-lg">
                        <select name="semester"
                            class="appearance-none w-50 bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                            <option value="">All Semesters</option>
                            <option value="1st" @selected(request('semester') == '1st')>1st Semester</option>
                            <option value="2nd" @selected(request('semester') == '2nd')>2nd Semester</option>
                            <option value="summer" @selected(request('semester') == 'summer')>Summer</option>
                        </select>
                        <x-icons name="chevron-down"
                            class="w-4 h-4 text-gray-400 absolute right-3 top-3 pointer-events-none" />
                    </div>

                    <button type="submit"
                        class="px-4 py-2 rounded-md bg-secondary/40 text-primary border border-secondary hover:bg-secondary/60 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 sm:text-sm font-medium">
                        Apply Filters
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search classes…"
                        class="px-4 py-2 w-50 rounded-md bg-white border border-gray-300 shadow-lg focus:border-accent focus:ring-accent sm:text-sm">

                    <button type="button"
                        class="px-4 py-2 w-50 text-white bg-primary rounded-md hover:bg-primary/80 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">
                        Join Class
                    </button>
                </div>
            </div>
        </form>

        {{-- Class Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($classes ?? [] as $class)
                <a href="{{ route('student.classroom', $class->id) }}" class="block rounded-xl">
                    <div
                        class="bg-white rounded-xl shadow-lg border border-secondary hover:shadow-xl hover:scale-[1.02] transition-all duration-200 cursor-pointer h-full">
                        {{-- Banner --}}
                        <div class="w-full h-40 rounded-t-xl overflow-hidden mb-2">
                            <div
                                class="w-full h-full bg-linear-to-br from-primary/50 via-accent/40 to-secondary/90 rounded-t-xl">
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="flex items-center justify-between p-4">
                            <div class="min-w-0">
                                <p class="text-sm text-primary/70">Subject</p>
                                <p class="text-2xl font-bold text-primary mt-1 truncate" title="{{ $class->code }}">
                                    {{ $class->code }}
                                </p>
                                @if ($class->name)
                                    <p class="text-xs text-primary/60 mt-1 truncate" title="{{ $class->name }}">
                                        {{ $class->name }}
                                    </p>
                                @endif
                            </div>
                            <div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center shrink-0">
                                <x-icons name="classes" class="w-5 h-5 text-primary" />
                            </div>
                        </div>

                        {{-- Footer Info --}}
                        <div class="px-4 border-t border-primary/30 py-2 space-y-1">
                            <p class="text-sm text-accent/70">
                                Section <span class="text-accent font-semibold">{{ $class->section ?? 'TBA' }}</span>
                            </p>
                            @if ($class->school_year)
                                <p class="text-xs text-primary/50">
                                    {{ $class->school_year }}
                                    @if ($class->semester)
                                        · {{ $class->semester }} semester
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div
                    class="col-span-full rounded-xl border-2 border-dashed border-secondary bg-white/80 px-8 py-14 text-center">
                    <div
                        class="mx-auto w-14 h-14 rounded-full bg-secondary flex items-center justify-center text-primary/40 mb-4">
                        <x-icons name="classes" class="w-7 h-7" />
                    </div>
                    <p class="text-base font-semibold text-primary">No Classes Found</p>
                    <p class="mt-2 text-sm text-primary/55 max-w-md mx-auto">
                        You are not enrolled in any classes yet, or no classes match your current filters.
                    </p>
                </div>
            @endforelse
        </div>

    </div>
</x-layout>
