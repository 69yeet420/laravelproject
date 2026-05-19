<x-layout title="Students">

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
        <h2 class="text-secondary text-2xl font-bold">Student Records</h2>
        <p class="text-secondary/80 font-semibold">Manage student information and subject assignments.</p>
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

        {{-- ── Add Student Form ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary p-6">
            <p class="text-sm font-semibold text-primary mb-1">Add New Student</p>
            <p class="text-xs text-primary/50 mb-4">Link an existing <span class="font-semibold">student</span> user
                account to a student profile.</p>

            @if ($availableStudentUsers->isEmpty())
                <p class="text-sm text-primary/50 py-2">
                    No unlinked student accounts found.
                    <a href="{{ route('admin.users.index') }}" class="text-accent hover:underline font-semibold">Create
                        a student user first →</a>
                </p>
            @else
                <form action="{{ route('admin.student.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-primary/70 mb-1">User Account</label>
                            <select name="user_id" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                                <option value="" disabled selected>Select a student user</option>
                                @foreach ($availableStudentUsers as $u)
                                    <option value="{{ $u->id }}"
                                        {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }} — {{ $u->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                placeholder="First name" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                placeholder="Last name" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Date of Birth</label>
                            <input type="date" name="dob" value="{{ old('dob') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Contact Number</label>
                            <input type="text" name="contact_number" value="{{ old('contact_number') }}"
                                placeholder="09xxxxxxxxx" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-primary/70 mb-1">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                placeholder="Home address" required
                                class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition">
                        </div>

                    </div>

                    {{-- Subject checkboxes --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-primary/70 mb-2">Assigned Subjects</label>
                        <div
                            class="border border-secondary rounded-lg bg-secondary/20 max-h-52 overflow-y-auto divide-y divide-secondary">
                            @forelse ($subjects as $subject)
                                <label
                                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-secondary/50 cursor-pointer transition">
                                    <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}"
                                        class="w-4 h-4 rounded accent-primary"
                                        {{ in_array($subject->id, old('subject_ids', [])) ? 'checked' : '' }}>
                                    <span class="text-sm text-primary">
                                        <span class="font-semibold">{{ $subject->subject_code }}</span>
                                        — {{ $subject->subject_name }}
                                    </span>
                                </label>
                            @empty
                                <p class="px-4 py-3 text-sm text-primary/50">No subjects available yet.</p>
                            @endforelse
                        </div>
                        <p class="text-xs text-primary/40 mt-1">Optional — can be assigned later.</p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                            Add Student
                        </button>
                    </div>
                </form>
            @endif
        </div>

        {{-- ── Student Table ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-primary">Student Records</p>
                    <p class="text-xs text-primary/50">{{ $students->count() }}
                        student{{ $students->count() !== 1 ? 's' : '' }} total</p>
                </div>
            </div>

            @if ($students->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-secondary/50 border-b border-secondary">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    ID</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Name</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    DOB</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Address</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Contact</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Email</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Subjects</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Added</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary">
                            @foreach ($students as $student)
                                <tr class="hover:bg-secondary/30 transition">
                                    <td class="px-4 py-3 text-primary/60">{{ $student->id }}</td>
                                    <td class="px-4 py-3 font-medium text-primary">{{ $student->name }}</td>
                                    <td class="px-4 py-3 text-primary/70">
                                        {{ \Carbon\Carbon::parse($student->dob)->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 text-primary/70 max-w-[160px] truncate">
                                        {{ $student->address }}</td>
                                    <td class="px-4 py-3 text-primary/70">{{ $student->contact_number }}</td>
                                    <td class="px-4 py-3 text-primary/70">{{ $student->email }}</td>

                                    <td class="px-4 py-3">
                                        @if ($student->subjects->count() > 0)
                                            <details class="group">
                                                <summary
                                                    class="text-xs font-semibold text-accent cursor-pointer select-none hover:underline">
                                                    {{ $student->subjects->count() }}
                                                    subject{{ $student->subjects->count() !== 1 ? 's' : '' }}
                                                </summary>
                                                <ul class="mt-2 space-y-1.5 text-xs text-primary/70">
                                                    @foreach ($student->subjects as $subject)
                                                        <li
                                                            class="border border-secondary rounded-md px-2 py-1.5 bg-secondary/30">
                                                            <span
                                                                class="font-semibold text-primary">{{ $subject->subject_code }}</span>
                                                            — {{ $subject->subject_name }}<br>
                                                            {{ optional($subject->class_date)->format('M d, Y') ?? 'No date' }}
                                                            ·
                                                            {{ $subject->class_time ?? 'No time' }} ·
                                                            {{ $subject->faculty->name ?? 'No professor' }} ·
                                                            Room {{ $subject->room_number ?? 'TBA' }} ·
                                                            {{ $subject->class_type ?? 'TBA' }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @else
                                            <span class="text-xs text-primary/40">None assigned</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-primary/60 whitespace-nowrap">
                                        {{ $student->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center text-primary/40 text-sm">
                    No students found. Add one above.
                </div>
            @endif
        </div>

    </div>

</x-layout>
