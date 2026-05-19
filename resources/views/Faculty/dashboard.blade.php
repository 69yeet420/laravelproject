<x-layout title="Dashboard">

    <x-slot:aside>
        <!-- Sidebar -->
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <!-- Logo icon -->
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>

                <span class="text-lg font-semibold text-primary">Faculty</span>
            </div>
        </div>


        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-md font-semibold text-accent mb-4">
                Dashboard Menu
            </h3>

            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>

            <x-nav-link href="{{ route('faculty.classes') }}" icon="classes">Classes</x-nav-link>


            <h3 class="text-md font-semibold text-accent mt-8 mb-4">
                Information Menu
            </h3>

            <x-nav-link href="{{ route('faculty.grades') }}" icon="chart-bar">Grades</x-nav-link>

            <x-nav-link href="{{ route('faculty.schedule') }}" icon="calendar">Schedule</x-nav-link>
        </nav>


        <!-- Sidebar Footer -->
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
                Welcome back, {{ $teacher->first_name ?? 'Faculty' }}
            </h2>
            <p class="text-secondary/80 font-semibold">
                {{ $pendingGrades > 0 ? "You have {$pendingGrades} pending grade " . ($pendingGrades === 1 ? 'submission' : 'submissions') . '.' : 'All grades are up to date.' }}
            </p>
        </div>
    </div>

    <div class="space-y-6 m-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students Card -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Total Students</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $totalStudents }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="users" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-accent mt-3">Across all your classes</p>
            </div>

            <!-- Active Classes Card -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Active Classes</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $activeClasses }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="book" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-accent mt-3">Assigned to you</p>
            </div>

            <!-- Pending Grades Card -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Pending Grades</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $pendingGrades }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="document" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-{{ $pendingGrades > 0 ? 'accent' : 'green-600' }} mt-3">
                    {{ $pendingGrades > 0 ? 'Terms not yet submitted' : 'All terms submitted' }}
                </p>
            </div>

            <!-- Classes Today Card -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-secondary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-primary/70">Classes Today</p>
                        <p class="text-2xl font-bold text-primary mt-1">{{ $classesToday }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center">
                        <x-icons name="clock" class="w-6 h-6 text-primary" />
                    </div>
                </div>
                <p class="text-sm text-primary/70 mt-3">{{ now()->format('l') }}</p>
            </div>
        </div>

        <!-- Recent Activity & Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Activity -->
            <div class="lg:col-span-1 bg-white rounded-xl shadow-lg border border-secondary">
                <div class="p-6 border-b border-secondary">
                    <h3 class="text-lg font-semibold text-primary">Recent Activity</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center shrink-0">
                            <x-icons name="check-circle" class="w-5 h-5 text-primary" />
                        </div>
                        <div>
                            <p class="text-primary">Grade submitted for IT101 - Midterm Exam</p>
                            <p class="text-sm text-accent">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center shrink-0">
                            <x-icons name="calendar" class="w-5 h-5 text-primary" />
                        </div>
                        <div>
                            <p class="text-primary">New meeting scheduled with Department Head</p>
                            <p class="text-sm text-accent">Yesterday</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center shrink-0">
                            <x-icons name="document" class="w-5 h-5 text-primary" />
                        </div>
                        <div>
                            <p class="text-primary">Course materials uploaded for IT201</p>
                            <p class="text-sm text-accent">2 days ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="bg-white rounded-xl shadow-lg border border-secondary">
                <div class="p-6 border-b border-secondary">
                    <h3 class="text-lg font-semibold text-primary">Documents</h3>
                </div>

                <div class="p-6 space-y-4">
                    @if ($files->isEmpty())
                        <p class="text-accent text-sm">No files uploaded yet.</p>
                    @else
                        @foreach ($files as $file)
                            <div class="flex justify-between">
                                <div class="flex gap-3">
                                    <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                                        <x-icons name="document" class="w-4 h-4 text-accent" />
                                    </div>
                                    <div>
                                        <p class="text-sm text-primary font-medium">{{ $file->name }}</p>
                                        <p class="text-sm text-accent">{{ $file->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <a href="{{ route('faculty.files.download', $file->id) }}"
                                        class="p-2 rounded-lg text-primary hover:bg-primary/10">
                                        <x-icons name="download" class="w-5 h-5" />
                                    </a>
                                    {{-- <button type="button" class="p-2 rounded-lg text-primary hover:bg-primary/10">
                                        <x-icons name="trash" class="w-5 h-5" />
                                    </button> --}}
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>


            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-secondary">
                <div class="p-6 border-b border-secondary">
                    <h3 class="text-lg font-semibold text-primary">Quick Actions</h3>
                </div>

                <div class="p-6 space-y-3">
                    <button
                        class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                        <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                            <x-icons name="plus" class="w-4 h-4 text-accent" />
                        </div>
                        <span class="text-primary font-medium">Add New Class</span>
                    </button>

                    <button
                        class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                        <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                            <x-icons name="document" class="w-4 h-4 text-accent" />
                        </div>
                        <span class="text-primary font-medium">Submit Grades</span>
                    </button>

                    <button
                        class="w-full flex items-center gap-3 p-3 rounded-lg border border-secondary hover:bg-secondary transition-colors">
                        <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                            <x-icons name="mail" class="w-4 h-4 text-accent" />
                        </div>
                        <span class="text-primary font-medium">Post Announcement</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-layout>
