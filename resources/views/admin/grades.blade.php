<x-layout title="Grade Management">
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

        {{-- <div class="p-4 border-t border-primary/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary w-full text-left">
                    <x-icons name="cancel" class="w-5 h-5" />
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div> --}}
    </x-slot:aside>

    {{-- Page banner --}}
    <div
        class="px-4 py-8 mt-6 ml-6 bg-linear-to-br from-accent to-primary/50 rounded-l-lg shadow-lg border border-secondary">
        <h2 class="text-secondary text-2xl font-bold">Grade Management</h2>
        <p class="text-secondary/80 font-semibold">Review submitted grades and manage teacher edit requests.</p>
    </div>

    <div class="space-y-6 m-6">

        {{-- Flash messages --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <x-icons name="check-circle" class="w-4 h-4 shrink-0" />{{ session('success') }}
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════
             SECTION 1 — Submitted Grades Awaiting Approval
        ════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                        <x-icons name="document" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-primary">Submitted Grades</h3>
                        <p class="text-xs text-primary/55">Awaiting your approval before grades are finalized and
                            visible to students.</p>
                    </div>
                </div>
                @if ($pendingUploads->isNotEmpty())
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold">
                        {{ $pendingUploads->count() }} Pending
                    </span>
                @endif
            </div>

            @if ($pendingUploads->isEmpty())
                <div class="px-8 py-12 text-center">
                    <div
                        class="mx-auto w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-500 mb-3">
                        <x-icons name="check-circle" class="w-6 h-6" />
                    </div>
                    <p class="text-sm font-semibold text-primary">All caught up!</p>
                    <p class="text-xs text-primary/50 mt-1">No submitted grades pending approval.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-secondary/40 text-left">
                                <th class="px-6 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">#
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Teacher</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Subject</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Section</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">Term
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Submitted</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary/50">
                            @foreach ($pendingUploads as $i => $upload)
                                <tr class="hover:bg-secondary/20 transition-colors">
                                    <td class="px-6 py-4 text-primary/40 text-sm">{{ $i + 1 }}</td>
                                    <td class="px-4 py-4 font-semibold text-primary">{{ $upload->uploader->name }}</td>
                                    <td class="px-4 py-4 text-primary/80">{{ $upload->classRoom->code }}</td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-secondary/60 text-primary text-xs font-medium">
                                            {{ $upload->classRoom->section }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-100 text-blue-700 text-xs font-semibold capitalize">
                                            {{ $upload->term }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-xs text-primary/50">
                                        {{ $upload->submitted_at?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <button type="button"
                                            onclick="openApproveModal({{ $upload->id }}, '{{ $upload->uploader->name }}', '{{ $upload->classRoom->code }}', '{{ ucfirst($upload->term) }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-green-600 text-white text-xs font-semibold hover:bg-green-700 transition-colors">
                                            <x-icons name="check-circle" class="w-3.5 h-3.5" />
                                            Approve
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             SECTION 2 — Edit Requests
        ════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl shadow-lg border border-secondary overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent">
                        <x-icons name="edit" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-primary">Edit Requests</h3>
                        <p class="text-xs text-primary/55">Teachers requesting to modify already-approved grades.</p>
                    </div>
                </div>
                @if ($pendingRequests->isNotEmpty())
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold">
                        {{ $pendingRequests->count() }} Pending
                    </span>
                @endif
            </div>

            @if ($pendingRequests->isEmpty())
                <div class="px-8 py-12 text-center">
                    <div
                        class="mx-auto w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-primary/30 mb-3">
                        <x-icons name="edit" class="w-6 h-6" />
                    </div>
                    <p class="text-sm font-semibold text-primary">No Pending Edit Requests</p>
                    <p class="text-xs text-primary/50 mt-1">No teachers have requested grade edits at this time.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-secondary/40 text-left">
                                <th class="px-6 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">#
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Teacher</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Subject</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Section</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">Term
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Reason</th>
                                <th class="px-4 py-3 text-xs font-semibold text-primary/60 uppercase tracking-wide">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary/50">
                            @foreach ($pendingRequests as $i => $req)
                                <tr class="hover:bg-secondary/20 transition-colors">
                                    <td class="px-6 py-4 text-primary/40 text-sm">{{ $i + 1 }}</td>
                                    <td class="px-4 py-4 font-semibold text-primary">{{ $req->teacher->name }}</td>
                                    <td class="px-4 py-4 text-primary/80">{{ $req->classRoom->code }}</td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-secondary/60 text-primary text-xs font-medium">
                                            {{ $req->classRoom->section }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold capitalize">
                                            {{ $req->term }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-xs text-primary/60 max-w-xs">{{ $req->reason }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                onclick="openApproveEditModal({{ $req->id }}, '{{ $req->teacher->name }}', '{{ $req->classRoom->code }}', '{{ ucfirst($req->term) }}')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-green-600 text-white text-xs font-semibold hover:bg-green-700 transition-colors">
                                                <x-icons name="check-circle" class="w-3.5 h-3.5" />
                                                Approve
                                            </button>
                                            <button type="button"
                                                onclick="openDenyEditModal({{ $req->id }}, '{{ $req->teacher->name }}', '{{ $req->classRoom->code }}', '{{ ucfirst($req->term) }}')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition-colors">
                                                <x-icons name="cancel" class="w-3.5 h-3.5" />
                                                Deny
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

    {{-- ── APPROVE UPLOAD MODAL ──────────────────────────────────── --}}
    <div id="approveUploadModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('approveUploadModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                    <x-icons name="check-circle" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary">Approve Grades</h3>
                    <p id="approveUploadSub" class="text-xs text-primary/50 mt-0.5">Confirm grade approval</p>
                </div>
            </div>
            <p class="text-sm text-primary/70 leading-relaxed">
                Once approved, these grades will be finalized and visible to students. This action can only be reversed
                through a teacher edit request.
            </p>
            <form id="approveUploadForm" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                <button type="button" onclick="closeModal('approveUploadModal')"
                    class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-semibold transition-colors shadow-sm">
                    Confirm Approval
                </button>
            </form>
        </div>
    </div>

    {{-- ── APPROVE EDIT REQUEST MODAL ───────────────────────────── --}}
    <div id="approveEditModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('approveEditModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                    <x-icons name="check-circle" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary">Approve Edit Request</h3>
                    <p id="approveEditSub" class="text-xs text-primary/50 mt-0.5">Allow teacher to re-upload</p>
                </div>
            </div>
            <p class="text-sm text-primary/70 leading-relaxed">
                Approving this request will allow the teacher to re-upload grades for this term. The teacher will be
                notified.
            </p>
            <form id="approveEditForm" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                <button type="button" onclick="closeModal('approveEditModal')"
                    class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 text-sm font-semibold transition-colors shadow-sm">
                    Approve Request
                </button>
            </form>
        </div>
    </div>

    {{-- ── DENY EDIT REQUEST MODAL ──────────────────────────────── --}}
    <div id="denyEditModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50"
        onclick="if(event.target===this) closeModal('denyEditModal')">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6 space-y-4 mx-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                    <x-icons name="cancel" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary">Deny Edit Request</h3>
                    <p id="denyEditSub" class="text-xs text-primary/50 mt-0.5">Decline the teacher's request</p>
                </div>
            </div>
            <p class="text-sm text-primary/70 leading-relaxed">
                Denying this request will notify the teacher that their grade edit request has been declined. The
                approved grades remain locked.
            </p>
            <form id="denyEditForm" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                <button type="button" onclick="closeModal('denyEditModal')"
                    class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 text-sm font-medium transition-colors">Cancel</button>
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 text-sm font-semibold transition-colors shadow-sm">
                    Deny Request
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        function openApproveModal(uploadId, teacher, code, term) {
            document.getElementById('approveUploadSub').textContent =
                teacher + ' · ' + code + ' · ' + term;
            document.getElementById('approveUploadForm').action =
                '{{ route('admin.grades.approveUpload', '__ID__') }}'.replace('__ID__', uploadId);
            openModal('approveUploadModal');
        }

        function openApproveEditModal(reqId, teacher, code, term) {
            document.getElementById('approveEditSub').textContent =
                teacher + ' · ' + code + ' · ' + term;
            document.getElementById('approveEditForm').action =
                '{{ route('admin.grades.approveEditRequest', '__ID__') }}'.replace('__ID__', reqId);
            openModal('approveEditModal');
        }

        function openDenyEditModal(reqId, teacher, code, term) {
            document.getElementById('denyEditSub').textContent =
                teacher + ' · ' + code + ' · ' + term;
            document.getElementById('denyEditForm').action =
                '{{ route('admin.grades.denyEditRequest', '__ID__') }}'.replace('__ID__', reqId);
            openModal('denyEditModal');
        }
    </script>

</x-layout>
