<x-layout title="Students">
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

        @php
            $classId = $schoolClass->id ?? request()->query('class_id');
            $classQuery = $classId ? ['class_id' => $classId] : [];
        @endphp

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>

            <x-nav-link href="{{ route('classes.index', $classQuery) }}" icon="feed">Class Feed</x-nav-link>

            <x-nav-link href="{{ route('classes.files', $classQuery) }}" icon="activity">Class files</x-nav-link>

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

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    @php
        $classSection = $classSection ?? 'BSIT-3A';
        $students = $students ?? [];
    @endphp

    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('faculty.classes') }}" class="hover:text-accent transition-colors">Classes</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70">{{ $classSection }}</span>
            <span class="text-accent">/</span>
            <span class="text-accent/70">Students</span>
        </h1>
    </div>

    <div class="px-6 pt-6">
        <div class="flex items-center justify-between gap-6 mb-5">
            <h2 class="text-2xl font-bold text-accent/70">
                Students of {{ $classSection }}
            </h2>

            <div class="flex items-center gap-4">

                <input type="text" name="search" id="search" placeholder="Search students"
                    class="px-4 py-2 w-50 rounded-md bg-white border-gray-300 shadow-lg focus:border-accent focus:ring-accent sm:text-sm" />

                <button type="button"
                    class="px-4 py-2 w-50 text-white bg-primary rounded-md hover:bg-primary/80 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">Add
                    Student</button>

            </div>
        </div>

        <div class="flex items-center justify-between gap-6 mb-5">
            <p class="text-sm text-primary/70">Showing {{ count($students) }} of {{ count($students) }} students</p>



            <button type="button" class="relative p-2 rounded-lg text-primary hover:bg-primary/10">
                <x-icons name="exclamation" class="w-6 h-6" />
                <span class="absolute top-1 right-1 w-2 h-2 bg-accent rounded-full"></span>
            </button>
        </div>
    </div>

    <div class="m-6 bg-white rounded-xl shadow-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-secondary/20">
            <thead class="bg-secondary/10">
                <tr>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                        Student ID
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                        Student Name
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                        Email
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                        Section
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-secondary/10 bg-white">
                @forelse ($students as $student)
                    <tr class="hover:bg-primary/5">
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-primary/80">
                            {{ data_get($student, 'student_id') ?? (data_get($student, 'id') ?? '—') }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-primary/80">
                            {{ data_get($student, 'full_name') ?? (data_get($student, 'name') ?? '—') }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-primary/80">
                            {{ data_get($student, 'email') ?? '—' }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-primary/80">
                            {{ data_get($student, 'section') ?? (data_get($student, 'class_section') ?? $classSection) }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm">
                            <a href="#"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-primary/10 text-primary hover:bg-primary/20">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-accent/70">
                            No students found for {{ $classSection }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
