<x-layout title="Dashboard">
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

    {{-- Welcome Banner --}}
    <div
        class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
        <h2 class="text-secondary text-2xl font-bold">
            Welcome back, {{ $student->first_name ?? auth()->user()->name }}!
        </h2>
        <p class="text-secondary/80 font-semibold">
            {{ now()->format('l, F d, Y') }}
        </p>
    </div>

    <div class="space-y-6 m-6">

        {{-- Stats Row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Events --}}
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Events</p>
                        <p class="text-2xl font-bold text-primary mt-1">0</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="calendar" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-accent mt-3">No upcoming events</p>
            </div>

            {{-- Active Classes --}}
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Active Classes</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $activeClassCount }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="book" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-accent mt-3">This semester</p>
            </div>

            {{-- Pending Tasks --}}
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Pending Tasks</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $pendingCount }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="document" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-accent mt-3">Active or upcoming activities</p>
            </div>

        </div>

        {{-- Main Content Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Announcements --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg border border-secondary">
                <div class="p-6 border-b border-secondary">
                    <h3 class="text-lg font-semibold text-primary">Announcements</h3>
                </div>

                <div class="p-6 space-y-4">
                    @forelse ($announcements as $post)
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center shrink-0">
                                <x-icons name="feed" class="w-5 h-5 text-primary" />
                            </div>
                            <div class="min-w-0">
                                <p class="text-primary font-medium truncate">
                                    {{ $post->title ?: \Illuminate\Support\Str::limit($post->body, 60) }}
                                </p>
                                <p class="text-sm text-accent">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-8 text-primary/40 gap-2">
                            <x-icons name="feed" class="w-8 h-8" />
                            <span class="text-sm">No announcements yet.</span>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Calendar + Quick Links --}}
            <div class="space-y-6">

                {{-- Date Card --}}
                <a href="{{ route('student.schedule') }}" class="block">
                    <div class="rounded-xl overflow-hidden shadow-lg border border-secondary"
                        style="background: linear-gradient(135deg, #4c060d, #7a1f2b, #9c4b5d);">
                        <div class="p-6 text-white flex flex-col justify-between" style="min-height: 180px;">
                            <div class="flex items-center gap-2 text-sm font-semibold text-white/80">
                                <x-icons name="calendar" class="w-4 h-4" />
                                {{ $today->format('F Y') }}
                            </div>
                            <div>
                                <div class="text-white/70 text-base mt-4">{{ $today->format('l') }}</div>
                                <div class="text-white font-black mt-1" style="font-size: 64px; line-height: 1;">
                                    {{ $today->format('d') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- Quick Links --}}
                <div class="bg-white rounded-xl shadow-lg border border-secondary">
                    <div class="p-6 border-b border-secondary">
                        <h3 class="text-lg font-semibold text-primary">Quick Links</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('student.classes') }}"
                            class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                            <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                                <x-icons name="classes" class="w-4 h-4 text-accent" />
                            </div>
                            <span class="text-primary font-medium">My Classes</span>
                        </a>

                        <a href="{{ route('student.grades') }}"
                            class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                            <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                                <x-icons name="chart-bar" class="w-4 h-4 text-accent" />
                            </div>
                            <span class="text-primary font-medium">View Grades</span>
                        </a>

                        <a href="{{ route('student.schedule') }}"
                            class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                            <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                                <x-icons name="calendar" class="w-4 h-4 text-accent" />
                            </div>
                            <span class="text-primary font-medium">Class Schedule</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-layout>
