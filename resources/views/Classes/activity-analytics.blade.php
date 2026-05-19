<x-layout title="Activity Analytics - {{ $activity->title }}">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="chart-bar" class="w-5 h-5 text-white" />
                </div>

                <span class="text-lg font-semibold text-primary">Analytics</span>
            </div>
        </div>

        @php
            $classId = $activity->class_id ?? request()->query('class_id');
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
        $analytics = $analytics ?? [
            'totalStudents' => 0,
            'respondents' => 0,
            'avgScore' => 0,
            'maxScore' => null,
            'minScore' => null,
            'passRate' => 0,
            'passCount' => 0,
            'scoreDistribution' => [],
        ];
        $responses = $responses ?? collect();
    @endphp

    <!-- Header -->
    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('faculty.classes') }}" class="hover:text-accent transition-colors">Classes</a>
            <span class="text-accent">/</span>

            @if ($classSection)
                <span class="text-accent/70">{{ $classSection }}</span>
            @else
                <span class="text-accent/70">Section</span>
            @endif

            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Analytics</span>
        </h1>
    </div>

    <!-- Title -->
    <div class="px-6 pt-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-accent/70">{{ $activity->title }}</h2>

                <p class="mt-1 text-sm text-accent/60">Detailed performance analytics for this activity.</p>
            </div>

            <a href="{{ route('classes.assigned-activity', $classQuery) }}"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-primary hover:text-accent transition-colors">
                <x-icons name="chevron-left" class="w-4 h-4" />
                Back to Activities
            </a>
        </div>
    </div>

    <div class="px-6 pt-6 space-y-6">
        <!-- Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Total Students</dt>
                <dd class="mt-2 text-2xl font-bold text-primary">{{ $analytics['totalStudents'] }}</dd>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Respondents</dt>
                <dd class="mt-2 text-2xl font-bold text-accent">{{ $analytics['respondents'] }}</dd>
                <p class="mt-1 text-xs text-accent/60">
                    {{ $analytics['totalStudents'] > 0 ? round(($analytics['respondents'] / $analytics['totalStudents']) * 100, 1) : 0 }}%
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Average Score</dt>
                <dd class="mt-2 text-2xl font-bold text-primary">{{ $analytics['avgScore'] }}%</dd>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Highest Score</dt>
                <dd class="mt-2 text-2xl font-bold text-green-600">
                    {{ $analytics['maxScore'] !== null ? $analytics['maxScore'] . '%' : '—' }}
                </dd>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Lowest Score</dt>
                <dd class="mt-2 text-2xl font-bold text-red-600">
                    {{ $analytics['minScore'] !== null ? $analytics['minScore'] . '%' : '—' }}
                </dd>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                <dt class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Pass Rate</dt>
                <dd class="mt-2 text-2xl font-bold text-primary">{{ $analytics['passRate'] }}%</dd>
                <p class="mt-1 text-xs text-primary/60">
                    {{ $analytics['passCount'] }}/{{ $analytics['respondents'] }}
                </p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-primary">Pass vs Fail</h3>
                    <div class="px-3 py-1 rounded-full bg-primary/5 text-primary text-xs font-semibold">Live Data</div>
                </div>
                <div class="h-80 flex items-center justify-center"><canvas id="passFailChart"></canvas></div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-primary">Score Distribution</h3>
                    <div class="px-3 py-1 rounded-full bg-accent/5 text-accent text-xs font-semibold">Performance</div>
                </div>
                <div class="h-80"><canvas id="distributionChart"></canvas></div>
            </div>
        </div>

        @if (!empty($analytics['scoreDistribution']))
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-primary mb-4">Score Distribution Breakdown</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach ($analytics['scoreDistribution'] as $range => $count)
                        <div class="text-center">
                            <div class="mb-2">
                                <div class="bg-primary/10 rounded-xl p-4 flex items-center justify-center min-h-24">
                                    <span class="text-2xl font-bold text-primary">{{ $count }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-accent/70">{{ $range }}%</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Student Responses -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-primary">Student Responses</h3>
            </div>

            @if ($responses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-primary/70 uppercase tracking-wide">
                                    Student Name</th>
                                <th class="px-6 py-3 text-left font-semibold text-primary/70 uppercase tracking-wide">
                                    Email</th>
                                <th class="px-6 py-3 text-left font-semibold text-primary/70 uppercase tracking-wide">
                                    Score</th>
                                <th class="px-6 py-3 text-left font-semibold text-primary/70 uppercase tracking-wide">
                                    Status</th>
                                <th class="px-6 py-3 text-left font-semibold text-primary/70 uppercase tracking-wide">
                                    Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($responses as $response)
                                @php
                                    $scorePercent = $response->score ?? 0;
                                    $isPassing = $scorePercent >= ($activity->passing_score ?? 0);

                                    $statusColor = match ($response->status) {
                                        'submitted' => 'text-yellow-600 bg-yellow-50',
                                        'graded' => $isPassing
                                            ? 'text-green-600 bg-green-50'
                                            : 'text-red-600 bg-red-50',
                                        default => 'text-gray-600 bg-gray-50',
                                    };
                                @endphp

                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-primary">{{ $response->user->name }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-accent/70">{{ $response->user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if ($response->score !== null)
                                            <span class="font-semibold text-primary">{{ $response->score }}%</span>
                                        @else
                                            <span class="text-accent/50">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                            {{ ucfirst($response->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-accent/70">
                                        {{ $response->submitted_at?->format('M j, Y H:i') ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center text-accent/50">
                    <x-icons name="inbox" class="w-12 h-12 mx-auto mb-3 opacity-40" />
                    <p class="text-sm font-medium">No student responses yet</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passFailCtx = document.getElementById('passFailChart');

            if (passFailCtx) {
                new Chart(passFailCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Passed', 'Failed'],
                        datasets: [{
                            data: [
                                {{ $analytics['passCount'] }},
                                {{ $analytics['respondents'] - $analytics['passCount'] }}
                            ],
                            backgroundColor: ['#22c55e', '#ef4444'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            const distributionCtx = document.getElementById('distributionChart');
            if (distributionCtx) {
                new Chart(distributionCtx, {
                    type: 'bar',
                    data: {
                        labels: [
                            @foreach ($analytics['scoreDistribution'] as $range => $count)
                                '{{ $range }}%',
                            @endforeach
                        ],
                        datasets: [{
                            label: 'Students',
                            data: [
                                @foreach ($analytics['scoreDistribution'] as $count)
                                    {{ $count }},
                                @endforeach
                            ],
                            backgroundColor: '#7c0a02',
                            borderRadius: 10,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-layout>
