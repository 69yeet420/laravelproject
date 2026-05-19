<x-layout title="My Grades">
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

    {{-- Breadcrumb --}}
    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <span class="text-accent/70 font-medium">Academic Performance</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">View and track your grades across semesters.</p>
    </div>

    <div class="space-y-6 m-6">

        {{-- Filter Card --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary p-4">
            <div class="flex flex-wrap items-center gap-4">
                <span class="text-sm font-medium text-primary/70">Filter by:</span>

                <div class="relative shadow rounded-lg">
                    <select id="st-sy" onchange="filterGrades()"
                        class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                        <option value="">All School Years</option>
                        @foreach ($schoolYears ?? [] as $sy)
                            <option value="{{ $sy }}">S.Y. {{ str_replace('-', '–', $sy) }}</option>
                        @endforeach
                    </select>
                    <x-icons name="chevron-down"
                        class="w-4 h-4 text-gray-400 absolute right-3 top-3 pointer-events-none" />
                </div>

                <div class="relative shadow rounded-lg">
                    <select id="st-sem" onchange="filterGrades()"
                        class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded-lg focus:border-accent focus:ring-accent sm:text-sm">
                        <option value="">All Semesters</option>
                        <option value="1st">1st Semester</option>
                        <option value="2nd">2nd Semester</option>
                        <option value="summer">Summer</option>
                    </select>
                    <x-icons name="chevron-down"
                        class="w-4 h-4 text-gray-400 absolute right-3 top-3 pointer-events-none" />
                </div>
            </div>
        </div>

        {{-- Grades Table --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <x-icons name="chart-bar" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary">Grade Report</h3>
                    <p class="text-xs text-primary/55">Your enrolled subjects and corresponding grades. Grades are
                        visible only after approval by the registrar.</p>
                </div>
            </div>

            @if (empty($enrolledClasses))
                <div class="px-8 py-14 text-center">
                    <div
                        class="mx-auto w-14 h-14 rounded-full bg-secondary flex items-center justify-center text-primary/40 mb-4">
                        <x-icons name="chart-bar" class="w-7 h-7" />
                    </div>
                    <p class="text-base font-semibold text-primary">No Grades Yet</p>
                    <p class="mt-2 text-sm text-primary/55 max-w-md mx-auto">
                        You are not enrolled in any classes yet, or no grades have been approved by the registrar.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-secondary/40 text-left">
                                <th class="px-6 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">#
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Subject</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Section</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Period</th>
                                <th
                                    class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide text-center">
                                    Prelims</th>
                                <th
                                    class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide text-center">
                                    Midterms</th>
                                <th
                                    class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide text-center">
                                    Finals</th>
                                <th
                                    class="px-4 py-3 text-xs font-semibold text-primary uppercase tracking-wide text-center">
                                    Final Grade</th>
                                <th
                                    class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide text-center">
                                    Equiv</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="gradeRows" class="divide-y divide-secondary/50">
                            @foreach ($enrolledClasses as $i => $item)
                                <tr class="hover:bg-secondary/20 transition-colors" data-sy="{{ $item['school_year'] }}"
                                    data-sem="{{ $item['semester'] }}">
                                    <td class="px-6 py-4 text-primary/40 text-sm">{{ $i + 1 }}</td>
                                    <td class="px-4 py-4">
                                        <div class="font-semibold text-primary">{{ $item['code'] }}</div>
                                        <div class="text-xs text-primary/50 mt-0.5">{{ $item['name'] }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-secondary/60 text-primary text-xs font-medium">
                                            {{ $item['section'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-xs text-primary/50 leading-relaxed">
                                        S.Y. {{ str_replace('-', '–', $item['school_year']) }}<br>
                                        {{ $item['semester'] === '1st' ? '1st Sem' : ($item['semester'] === '2nd' ? '2nd Sem' : 'Summer') }}
                                    </td>
                                    {{-- Prelims --}}
                                    <td class="px-4 py-4 text-center">
                                        @if (!empty($item['prelims_avg']) && $item['prelims_avg'] !== '—')
                                            <div class="font-medium text-primary">{{ $item['prelims_avg'] }}</div>
                                            @if (!empty($item['prelims_equiv']) && $item['prelims_equiv'] !== '—')
                                                <div class="text-xs text-primary/40">{{ $item['prelims_equiv'] }}</div>
                                            @endif
                                        @else
                                            <span class="text-primary/30">—</span>
                                        @endif
                                    </td>
                                    {{-- Midterms --}}
                                    <td class="px-4 py-4 text-center">
                                        @if (!empty($item['midterms_avg']) && $item['midterms_avg'] !== '—')
                                            <div class="font-medium text-primary">{{ $item['midterms_avg'] }}</div>
                                            @if (!empty($item['midterms_equiv']) && $item['midterms_equiv'] !== '—')
                                                <div class="text-xs text-primary/40">{{ $item['midterms_equiv'] }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-primary/30">—</span>
                                        @endif
                                    </td>
                                    {{-- Finals --}}
                                    <td class="px-4 py-4 text-center">
                                        @if (!empty($item['finals_avg']) && $item['finals_avg'] !== '—')
                                            <div class="font-medium text-primary">{{ $item['finals_avg'] }}</div>
                                            @if (!empty($item['finals_equiv']) && $item['finals_equiv'] !== '—')
                                                <div class="text-xs text-primary/40">{{ $item['finals_equiv'] }}</div>
                                            @endif
                                        @else
                                            <span class="text-primary/30">—</span>
                                        @endif
                                    </td>
                                    {{-- Final Grade --}}
                                    <td class="px-4 py-4 text-center font-bold text-accent">
                                        {{ $item['final_grade'] ?? '—' }}
                                    </td>
                                    {{-- Final Equiv --}}
                                    <td class="px-4 py-4 text-center text-sm text-primary/70">
                                        {{ $item['final_equiv'] ?? '—' }}
                                    </td>
                                    {{-- Remarks --}}
                                    <td class="px-4 py-4">
                                        @if (($item['remarks'] ?? '') === 'Passed')
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Passed</span>
                                        @elseif (($item['remarks'] ?? '') === 'Failed')
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-semibold">Failed</span>
                                        @else
                                            <span class="text-primary/30 text-sm">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

    <script>
        function filterGrades() {
            const sy = document.getElementById('st-sy').value;
            const sem = document.getElementById('st-sem').value;
            document.querySelectorAll('#gradeRows tr').forEach(row => {
                const matchSy = !sy || (row.dataset.sy === sy);
                const matchSem = !sem || (row.dataset.sem === sem);
                row.style.display = matchSy && matchSem ? '' : 'none';
            });
        }
    </script>
</x-layout>
