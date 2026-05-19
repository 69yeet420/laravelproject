<x-layout title="Schedule">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Faculty</span>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-md font-semibold text-accent mb-4">Dashboard Menu</h3>
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>
            <x-nav-link href="{{ route('faculty.classes') }}" icon="classes">Classes</x-nav-link>
            <h3 class="text-md font-semibold text-accent mt-8 mb-4">Information Menu</h3>
            <x-nav-link href="{{ route('faculty.grades') }}" icon="chart-bar">Grades</x-nav-link>
            <x-nav-link href="{{ route('faculty.schedule') }}" icon="calendar">Schedule</x-nav-link>
        </nav>

        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    <div>
        <div
            class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
            <h2 class="text-secondary text-2xl font-bold">
                Teaching Schedule
            </h2>
            <p class="text-secondary/80 font-semibold">
                View your weekly classes, rooms, and teaching load.
            </p>
        </div>
    </div>


    <div class="space-y-6 m-6">

        {{-- Today's Classes --}}
        @php $todayClasses = $grouped->get($today, collect()); @endphp

        <div class="bg-white rounded-xl shadow-lg border border-secondary p-5 space-y-3">
            <h2 class="text-lg font-semibold text-primary">
                Today — <span class="text-accent">{{ $today }}</span>
            </h2>

            @if ($todayClasses->isEmpty())
                <p class="text-sm text-primary/50">No classes scheduled for today.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach ($todayClasses as $schedule)
                        <div class="rounded-lg border-l-4 border-accent bg-accent/5 p-4 space-y-1">
                            <p class="font-semibold text-sm text-primary">{{ $schedule->schoolClass->name }}</p>
                            <p class="text-xs text-primary/50">
                                {{ $schedule->schoolClass->code }} · {{ $schedule->schoolClass->section }}
                            </p>
                            <p class="text-xs text-accent font-medium">
                                {{ \Carbon\Carbon::parse($schedule->time_start)->format('g:i A') }}
                                –
                                {{ \Carbon\Carbon::parse($schedule->time_end)->format('g:i A') }}
                            </p>
                            @if ($schedule->schoolClass->room)
                                <p class="text-xs text-primary/40">Room {{ $schedule->schoolClass->room }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Weekly Timetable --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">
            <div class="p-5 border-b border-secondary">
                <h2 class="text-lg font-semibold text-primary">Weekly Timetable</h2>
            </div>

            @php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            @endphp

            <div class="divide-y divide-secondary">
                @foreach ($days as $day)
                    @php $dayClasses = $grouped->get($day, collect()); @endphp

                    <div class="flex flex-col sm:flex-row {{ $day === $today ? 'bg-accent/5' : '' }}">

                        <div
                            class="w-full sm:w-36 shrink-0 px-5 py-4 flex sm:flex-col justify-between sm:justify-start sm:gap-1">
                            <span class="font-semibold text-sm {{ $day === $today ? 'text-accent' : 'text-primary' }}">
                                {{ $day }}
                            </span>
                            @if ($day === $today)
                                <span
                                    class="text-xs bg-accent text-white px-2 py-0.5 rounded-full font-medium self-start">
                                    Today
                                </span>
                            @endif
                        </div>

                        <div class="flex-1 px-5 py-4 flex flex-wrap gap-3">
                            @if ($dayClasses->isEmpty())
                                <span class="text-sm text-primary/40 italic">No classes</span>
                            @else
                                @foreach ($dayClasses as $schedule)
                                    <div
                                        class="rounded-lg border border-secondary bg-gray-50 px-4 py-3 min-w-[180px] space-y-0.5">
                                        <p class="font-semibold text-sm text-primary">
                                            {{ $schedule->schoolClass->name }}
                                        </p>
                                        <p class="text-xs text-primary/50">
                                            {{ $schedule->schoolClass->code }} · {{ $schedule->schoolClass->section }}
                                        </p>
                                        <p class="text-xs text-accent font-medium">
                                            {{ \Carbon\Carbon::parse($schedule->time_start)->format('g:i A') }}
                                            –
                                            {{ \Carbon\Carbon::parse($schedule->time_end)->format('g:i A') }}
                                        </p>
                                        @if ($schedule->schoolClass->room)
                                            <p class="text-xs text-primary/40">Room {{ $schedule->schoolClass->room }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-layout>
