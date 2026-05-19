<x-layout title="Admin Dashboard">

    {{-- ═══════════════════════════════════════════
         SIDEBAR
    ════════════════════════════════════════════ --}}
    <x-slot:aside>

        {{-- Brand --}}
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Admin</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <h3 class="text-xs font-semibold text-accent uppercase tracking-wider mb-4">Admin Menu</h3>

            <x-nav-link href="{{ route('admin.dashboard') }}" icon="home">Dashboard</x-nav-link>
            <x-nav-link href="{{ route('admin.grades.index') }}" icon="chart-bar">Grade Management</x-nav-link>
            <x-nav-link href="{{ route('admin.students.index') }}" icon="users">Students</x-nav-link>
            <x-nav-link href="{{ route('admin.faculties.index') }}" icon="book">Faculty</x-nav-link>
            <x-nav-link href="{{ route('admin.users.index') }}" icon="cog">Users</x-nav-link>
        </nav>

    </x-slot:aside>

    {{-- ═══════════════════════════════════════════
         PAGE BANNER
    ════════════════════════════════════════════ --}}
    <div
        class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
        <h2 class="text-secondary text-2xl font-bold">
            Welcome back, {{ auth()->user()->name }}
        </h2>
        <p class="text-secondary/80 font-semibold">
            Here's an overview of your system activity.
        </p>
    </div>

    {{-- ═══════════════════════════════════════════
         MAIN CONTENT
    ════════════════════════════════════════════ --}}
    <div class="space-y-6 m-6">

        {{-- Flash Message --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <x-icons name="check-circle" class="w-4 h-4 shrink-0" />
                {{ session('success') }}
            </div>
        @endif

        {{-- ═══════════════════════════════════════
             STAT CARDS
        ════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Students --}}
            <div class="bg-white rounded-xl p-5 shadow-sm border border-secondary hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-primary/60 font-medium uppercase tracking-wide">Students</p>
                        <p class="text-3xl font-bold text-primary mt-1">{{ $studentCount ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background:#f4e8ff; color:#7e22ce; border:1px solid #ead3ff;">
                        <x-icons name="users" class="w-6 h-6" />
                    </div>
                </div>
            </div>

            {{-- Faculty --}}
            <div class="bg-white rounded-xl p-5 shadow-sm border border-secondary hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-primary/60 font-medium uppercase tracking-wide">Faculty</p>
                        <p class="text-3xl font-bold text-primary mt-1">{{ $facultyCount ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background:#eaf4ff; color:#1d6ac9; border:1px solid #cfe5ff;">
                        <x-icons name="book" class="w-6 h-6" />
                    </div>
                </div>
            </div>

            {{-- Classes / Subjects --}}
            <div class="bg-white rounded-xl p-5 shadow-sm border border-secondary hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-primary/60 font-medium uppercase tracking-wide">Classes</p>
                        <p class="text-3xl font-bold text-primary mt-1">{{ $subjectCount ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background:#e9f8ee; color:#16a34a; border:1px solid #ccefd8;">
                        <x-icons name="classes" class="w-6 h-6" />
                    </div>
                </div>
            </div>

            {{-- User Accounts --}}
            <div class="bg-white rounded-xl p-5 shadow-sm border border-secondary hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-primary/60 font-medium uppercase tracking-wide">User Accounts</p>
                        <p class="text-3xl font-bold text-primary mt-1">{{ $userCount ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                        style="background:#fdeaf1; color:#8a0f3d; border:1px solid #f5cddd;">
                        <x-icons name="cog" class="w-6 h-6" />
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════
             BOTTOM ROW: Chart + Create Post
        ════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- ── Student Growth Chart ── --}}
            <div class="bg-white rounded-xl shadow-sm border border-secondary p-5 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                            style="background:#e9f8ee; color:#16a34a; border:1px solid #ccefd8;">
                            <x-icons name="chart-bar" class="w-5 h-5" />
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-primary">Student Accounts Created</p>
                            <p class="text-xs text-primary/50">Session: {{ date('Y') }}-{{ date('Y') + 1 }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full"
                        style="color:#16a34a; background:#e9f8ee; border:1px solid #ccefd8;">
                        {{ date('Y') }}
                    </span>
                </div>

                <div class="flex-1 min-h-[200px]">
                    <canvas id="studentMonthlyChart" style="width:100%; height:200px;"></canvas>
                </div>
            </div>

            {{-- ── Create Post ── --}}
            <div class="bg-white rounded-xl shadow-sm border border-secondary p-5 flex flex-col">
                <p class="text-sm font-semibold text-primary mb-3">Create Announcement</p>

                <form method="POST" action="{{ route('admin.post.store') }}">
                    @csrf
                    <textarea name="content" rows="5" placeholder="Write an announcement for students and faculty…"
                        class="w-full px-4 py-3 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 resize-none focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/30 transition"></textarea>

                    <div class="mt-3 flex justify-end">
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                            Post
                        </button>
                    </div>
                </form>

                {{-- Recent Posts --}}
                @if (isset($recentPosts) && $recentPosts->count())
                    <div class="mt-4 space-y-2 border-t border-secondary pt-4">
                        <p class="text-xs font-semibold text-primary/50 uppercase tracking-wide">Recent Posts</p>
                        @foreach ($recentPosts->take(3) as $post)
                            <div class="rounded-lg bg-secondary/30 border border-secondary px-3 py-2">
                                <p class="text-sm text-primary leading-snug">{{ $post->content }}</p>
                                <p class="text-xs text-primary/40 mt-1">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- ═══════════════════════════════════════
             PENDING GRADE APPROVALS QUICK VIEW
        ════════════════════════════════════════ --}}
        @if (isset($pendingGradeCount) && $pendingGradeCount > 0)
            <div class="bg-white rounded-xl shadow-sm border border-secondary p-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-primary/10">
                            <x-icons name="exclamation" class="w-5 h-5 text-primary" />
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-primary">Pending Grade Approvals</p>
                            <p class="text-xs text-primary/50">
                                {{ $pendingGradeCount }} submission{{ $pendingGradeCount > 1 ? 's' : '' }} awaiting
                                your review.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('admin.grades.index') }}"
                        class="text-sm font-semibold text-accent underline underline-offset-2 hover:text-primary transition">
                        Review →
                    </a>
                </div>
            </div>
        @endif

    </div>

    {{-- ═══════════════════════════════════════════
         CHART SCRIPT
    ════════════════════════════════════════════ --}}
    <script>
        (function() {
            let chartPoints = [];
            let hoveredPoint = null;

            function drawChart() {
                const canvas = document.getElementById('studentMonthlyChart');
                if (!canvas) return;

                const ctx = canvas.getContext('2d');
                const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                const data = @json($monthlyStudentAccounts ?? array_fill(0, 12, 0));

                const dpr = window.devicePixelRatio || 1;
                const cssW = canvas.parentElement.clientWidth;
                const cssH = 200;

                canvas.style.width = cssW + 'px';
                canvas.style.height = cssH + 'px';
                canvas.width = cssW * dpr;
                canvas.height = cssH * dpr;
                ctx.scale(dpr, dpr);

                const W = cssW,
                    H = cssH;
                const pL = 40,
                    pR = 16,
                    pT = 12,
                    pB = 30;
                const cW = W - pL - pR,
                    cH = H - pT - pB;

                const maxVal = Math.max(...data, 4);
                const gridMax = Math.ceil(maxVal);

                ctx.clearRect(0, 0, W, H);

                // grid lines + y-labels
                ctx.lineWidth = 1;
                ctx.strokeStyle = '#eeece6';
                ctx.fillStyle = '#6b7280';
                ctx.font = '500 10px "Instrument Sans", sans-serif';
                ctx.textAlign = 'right';

                for (let i = 0; i <= gridMax; i++) {
                    const y = pT + cH - (cH / gridMax) * i;
                    ctx.beginPath();
                    ctx.moveTo(pL, y);
                    ctx.lineTo(W - pR, y);
                    ctx.stroke();
                    if (i > 0) ctx.fillText(i, pL - 6, y + 4);
                }

                // x-labels
                ctx.textAlign = 'center';
                for (let i = 0; i < labels.length; i++) {
                    const x = pL + (cW / (labels.length - 1)) * i;
                    ctx.fillText(labels[i], x, H - 8);
                }

                // build points
                chartPoints = data.map((v, i) => ({
                    x: pL + (cW / (labels.length - 1)) * i,
                    y: pT + cH - ((Number(v) || 0) / gridMax) * cH,
                    value: Number(v) || 0,
                    label: labels[i],
                }));

                // gradient fill under line
                const grad = ctx.createLinearGradient(0, pT, 0, pT + cH);
                grad.addColorStop(0, 'rgba(76,5,13,0.13)');
                grad.addColorStop(1, 'rgba(76,5,13,0)');

                ctx.beginPath();
                ctx.moveTo(chartPoints[0].x, chartPoints[0].y);
                chartPoints.forEach(p => ctx.lineTo(p.x, p.y));
                ctx.lineTo(chartPoints[chartPoints.length - 1].x, pT + cH);
                ctx.lineTo(chartPoints[0].x, pT + cH);
                ctx.closePath();
                ctx.fillStyle = grad;
                ctx.fill();

                // line
                ctx.beginPath();
                ctx.lineWidth = 2.5;
                ctx.strokeStyle = '#4c050d';
                ctx.lineJoin = 'round';
                ctx.lineCap = 'round';
                ctx.moveTo(chartPoints[0].x, chartPoints[0].y);
                chartPoints.forEach(p => ctx.lineTo(p.x, p.y));
                ctx.stroke();

                // dots
                chartPoints.forEach(p => {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, 3.5, 0, Math.PI * 2);
                    ctx.fillStyle = '#4c050d';
                    ctx.fill();
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#fff';
                    ctx.stroke();
                });

                // hover tooltip
                if (hoveredPoint) {
                    const p = hoveredPoint;

                    ctx.setLineDash([3, 4]);
                    ctx.strokeStyle = '#ccc';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(p.x, pT);
                    ctx.lineTo(p.x, pT + cH);
                    ctx.stroke();
                    ctx.setLineDash([]);

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, 6, 0, Math.PI * 2);
                    ctx.fillStyle = '#fff';
                    ctx.fill();
                    ctx.lineWidth = 2.5;
                    ctx.strokeStyle = '#4c050d';
                    ctx.stroke();

                    const text = p.label + ': ' + p.value;
                    ctx.font = '600 11px "Instrument Sans", sans-serif';
                    const tw = ctx.measureText(text).width + 20;
                    const th = 26;
                    let tx = p.x - tw / 2;
                    let ty = p.y - 38;
                    if (tx < 4) tx = 4;
                    if (tx + tw > W - 4) tx = W - tw - 4;
                    if (ty < 4) ty = p.y + 14;

                    ctx.fillStyle = '#fff';
                    ctx.shadowColor = 'rgba(0,0,0,0.10)';
                    ctx.shadowBlur = 8;
                    roundRect(ctx, tx, ty, tw, th, 7);
                    ctx.fill();
                    ctx.shadowBlur = 0;
                    ctx.strokeStyle = '#e5e2da';
                    ctx.lineWidth = 1;
                    ctx.stroke();

                    ctx.fillStyle = '#1a1b1d';
                    ctx.fillText(text, tx + 10, ty + 17);
                }
            }

            function roundRect(ctx, x, y, w, h, r) {
                ctx.beginPath();
                ctx.moveTo(x + r, y);
                ctx.lineTo(x + w - r, y);
                ctx.quadraticCurveTo(x + w, y, x + w, y + r);
                ctx.lineTo(x + w, y + h - r);
                ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
                ctx.lineTo(x + r, y + h);
                ctx.quadraticCurveTo(x, y + h, x, y + h - r);
                ctx.lineTo(x, y + r);
                ctx.quadraticCurveTo(x, y, x + r, y);
                ctx.closePath();
            }

            document.addEventListener('DOMContentLoaded', function() {
                const canvas = document.getElementById('studentMonthlyChart');
                if (!canvas) return;

                canvas.addEventListener('mousemove', function(e) {
                    const rect = canvas.getBoundingClientRect();
                    const mx = e.clientX - rect.left;
                    const my = e.clientY - rect.top;
                    hoveredPoint = null;
                    for (const p of chartPoints) {
                        if (Math.hypot(mx - p.x, my - p.y) < 16) {
                            hoveredPoint = p;
                            break;
                        }
                    }
                    drawChart();
                });

                canvas.addEventListener('mouseleave', function() {
                    hoveredPoint = null;
                    drawChart();
                });

                drawChart();
            });

            window.addEventListener('resize', function() {
                hoveredPoint = null;
                drawChart();
            });
        })();
    </script>

</x-layout>
