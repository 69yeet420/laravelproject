<x-layout title="Users">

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
        <h2 class="text-secondary text-2xl font-bold">User Accounts</h2>
        <p class="text-secondary/80 font-semibold">Manage admin, faculty, and student login accounts.</p>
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

        {{-- ── Add User Form ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary p-6">
            <p class="text-sm font-semibold text-primary mb-1">Add New User</p>
            <p class="text-xs text-primary/50 mb-4">Create a login account for admin, faculty, or student access.</p>

            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Role</label>
                        <select name="role" required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            <option value="" disabled selected>Select role</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Faculty</option>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email address"
                            required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Password</label>
                        <input type="password" name="password" placeholder="Min. 6 characters" required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                </div>

                <div class="flex justify-end mt-4">
                    <button type="submit"
                        class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                        Add User
                    </button>
                </div>
            </form>
        </div>

        {{-- ── User Table ── --}}
        <div class="bg-white rounded-xl shadow-sm border border-secondary overflow-hidden">

            <div class="px-6 py-4 border-b border-secondary flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <p class="text-sm font-semibold text-primary">User Records</p>
                    <p class="text-xs text-primary/50">All registered system accounts</p>
                </div>

                {{-- Role filter tabs --}}
                <div class="flex gap-2 flex-wrap" id="filterTabs">
                    <button onclick="filterUsers('all', this)"
                        class="filter-tab active px-3 py-1.5 text-xs font-semibold rounded-full border border-primary bg-primary text-secondary transition">
                        All
                    </button>
                    <button onclick="filterUsers('admin', this)"
                        class="filter-tab px-3 py-1.5 text-xs font-semibold rounded-full border border-secondary text-primary/70 hover:bg-secondary transition">
                        Admin
                    </button>
                    <button onclick="filterUsers('teacher', this)"
                        class="filter-tab px-3 py-1.5 text-xs font-semibold rounded-full border border-secondary text-primary/70 hover:bg-secondary transition">
                        Faculty
                    </button>
                    <button onclick="filterUsers('student', this)"
                        class="filter-tab px-3 py-1.5 text-xs font-semibold rounded-full border border-secondary text-primary/70 hover:bg-secondary transition">
                        Student
                    </button>
                </div>
            </div>

            @if ($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-secondary/50 border-b border-secondary">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    ID</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Name</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Email</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Role</th>
                                <th class="text-left px-4 py-3 text-xs font-bold text-primary uppercase tracking-wide">
                                    Added</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary">
                            @foreach ($users as $user)
                                <tr class="hover:bg-secondary/30 transition user-row" data-role="{{ $user->role }}">
                                    <td class="px-4 py-3 text-primary/60">{{ $user->id }}</td>
                                    <td class="px-4 py-3 font-medium text-primary">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-primary/70">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="text-xs font-semibold px-2.5 py-1 rounded-full border
                                            @if ($user->role === 'admin') bg-red-50   border-red-200   text-red-700
                                            @elseif($user->role === 'teacher') bg-blue-50  border-blue-200  text-blue-700
                                            @else                          bg-purple-50 border-purple-200 text-purple-700 @endif">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-primary/60 whitespace-nowrap">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button type="button"
                                            class="open-edit-user text-xs font-semibold text-accent hover:underline"
                                            data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                            data-action="{{ route('admin.user.update', $user->id) }}">
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center text-primary/40 text-sm">No users found.</div>
            @endif
        </div>

    </div>

    {{-- ══════════════════════════════════════════
         EDIT USER MODAL
    ══════════════════════════════════════════ --}}
    <div id="editUserModal"
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-secondary overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-secondary bg-secondary/30">
                <div>
                    <p class="text-sm font-semibold text-primary">Edit User</p>
                    <p class="text-xs text-primary/50">Update the selected account information.</p>
                </div>
                <button type="button" id="closeEditUserModal"
                    class="w-7 h-7 flex items-center justify-center rounded-full text-primary/50 hover:bg-primary/10 hover:text-primary transition text-lg font-bold">
                    ×
                </button>
            </div>

            <div class="px-6 py-5">
                <form id="editUserForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Role</label>
                        <select name="role" id="editUserRole"
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                            <option value="admin">Admin</option>
                            <option value="teacher">Faculty</option>
                            <option value="student">Student</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Name</label>
                        <input type="text" name="name" id="editUserName" required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">Email</label>
                        <input type="email" name="email" id="editUserEmail" required
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-primary/70 mb-1">New Password</label>
                        <input type="password" name="password" placeholder="Leave blank to keep current password"
                            class="w-full px-4 py-2.5 rounded-lg border border-secondary bg-secondary/30 text-sm text-primary placeholder:text-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/20 transition">
                    </div>

                    <div class="flex justify-end gap-3 pt-1">
                        <button type="button" id="cancelEditUserModal"
                            class="px-4 py-2 rounded-lg border border-secondary text-sm font-medium text-primary/70 hover:bg-secondary transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-primary text-secondary text-sm font-semibold rounded-lg hover:bg-accent transition-colors">
                            Update User
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ── Role filter ──
            function filterUsers(role, btn) {
                document.querySelectorAll('.filter-tab').forEach(b => {
                    b.classList.remove('active', 'bg-primary', 'text-secondary', 'border-primary');
                    b.classList.add('border-secondary', 'text-primary/70');
                });
                btn.classList.add('active', 'bg-primary', 'text-secondary', 'border-primary');
                btn.classList.remove('border-secondary', 'text-primary/70');

                document.querySelectorAll('.user-row').forEach(row => {
                    row.style.display = (role === 'all' || row.dataset.role === role) ? '' : 'none';
                });
            }
            window.filterUsers = filterUsers;

            // ── Edit User modal ──
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');
            const closeBtn = document.getElementById('closeEditUserModal');
            const cancelBtn = document.getElementById('cancelEditUserModal');

            document.querySelectorAll('.open-edit-user').forEach(btn => {
                btn.addEventListener('click', function() {
                    form.action = this.dataset.action;
                    document.getElementById('editUserRole').value = this.dataset.role;
                    document.getElementById('editUserName').value = this.dataset.name;
                    document.getElementById('editUserEmail').value = this.dataset.email;
                    modal.classList.remove('hidden');
                });
            });

            function closeModal() {
                modal.classList.add('hidden');
            }
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });
        });
    </script>

</x-layout>
