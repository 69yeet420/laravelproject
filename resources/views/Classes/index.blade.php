<x-layout title="Class Feed">
    <x-slot:aside>
        <!-- Sidebar -->
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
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
        $feedPosts = $feedPosts ?? [];
    @endphp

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
            <span class="text-accent/70 font-medium">Class Feed</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Post announcements and activities visible to students in this class.</p>
    </div>

    <div class="flex flex-col items-center px-6 py-8 w-full">
        <section class="mb-10 rounded-xl border border-secondary bg-white shadow-lg overflow-hidden w-1/2"
            aria-labelledby="composer-heading">
            <div class="px-5 py-4 border-b border-secondary/80 bg-secondary/30 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <x-icons name="feed" class="w-5 h-5" />
                </div>
                <div>
                    <h2 id="composer-heading" class="text-base font-semibold text-primary">New post</h2>
                    <p class="text-xs text-primary/55">Students will see this on their class stream.</p>
                </div>
            </div>

            <form class="p-5 space-y-4" action="{{ route('classes.index.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @if (session('status'))
                    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('status') }}
                    </div>
                @endif

                <input type="hidden" name="class_id" value="{{ $schoolClass->id ?? old('class_id') }}" />

                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="flex-1 min-w-0">
                        <label for="post_type"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Post
                            type</label>
                        <div class="relative">
                            <select id="post_type" name="post_type"
                                class="w-full appearance-none bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent/30 text-sm">
                                <option value="announcement">Announcement</option>
                                <option value="activity">Activity / Assignment</option>
                                <option value="material">Material</option>
                            </select>
                            <x-icons name="chevron-down"
                                class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <label for="due_at"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Due
                            (activities)</label>
                        <input type="datetime-local" id="due_at" name="due_at"
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm" />
                    </div>
                </div>

                <div>
                    <label for="post_title"
                        class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Title</label>
                    <input type="text" id="post_title" name="title" value="{{ old('title') }}"
                        placeholder="Short headline"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35" />
                </div>

                <div>
                    <label for="post_body"
                        class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Details</label>
                    <textarea id="post_body" name="body" rows="5" required
                        placeholder="Write your announcement or activity instructions for the class…"
                        class="w-full bg-gray-50 border border-gray-200 text-primary py-3 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35 resize-y min-h-[120px]">{{ old('body') }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
                    <div class="space-y-2">
                        <label
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-dashed border-accent/25 text-primary/80 hover:bg-accent/5 cursor-pointer text-sm font-medium transition-colors">
                            <x-icons name="document" class="w-5 h-5 text-primary/60" />
                            <span>Attach files</span>
                            <input type="file" name="attachments[]" multiple class="sr-only"
                                onchange="previewFiles(this, 'file-preview')" />
                        </label>

                        <ul id="file-preview" class="space-y-1"></ul>
                    </div>

                    <button type="submit"
                        class="sm:ml-auto shrink-0 bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-accent/90 transition-colors font-medium text-sm shadow-sm">
                        Post
                    </button>
                </div>
            </form>
        </section>

        <section aria-labelledby="stream-heading" class="w-1/2">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 id="stream-heading" class="text-lg font-bold text-accent/80">Class Posts</h2>
                <span class="text-xs font-medium text-primary/50 uppercase tracking-wider">Newest first</span>
            </div>

            <ul class="space-y-4 list-none p-0 m-0">
                @forelse (collect($feedPosts) as $post)
                    @php
                        $type = data_get($post, 'type', 'Announcement');
                        $normalizedType = strtolower($type);
                        $isActivity = str_contains($normalizedType, 'activity');
                        $title = data_get($post, 'title');
                        $body = data_get($post, 'body');
                        $postedAt =
                            data_get($post, 'posted_at') ?? data_get($post, 'created_at')?->format('M j, Y · g:i A');
                        $author = data_get($post, 'author') ?? data_get($post, 'author_name');
                        $dueAt = data_get($post, 'due_at')?->format('M j, Y · g:i A');
                        $displayType = match ($normalizedType) {
                            'announcement' => 'Announcement',
                            'material' => 'Material',
                            default => 'Activity / Assignment',
                        };
                    @endphp
                    <li>
                        <article
                            class="rounded-xl border bg-white shadow-md overflow-hidden {{ $isActivity ? 'border-l-4 border-l-primary border-y border-r border-secondary/80' : 'border border-secondary/80 border-l-4 border-l-accent' }}">
                            <div class="px-5 py-4 flex flex-wrap items-start gap-3">
                                <div
                                    class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center {{ $isActivity ? 'bg-primary/10 text-primary' : 'bg-accent/10 text-accent' }}">
                                    @if ($isActivity)
                                        <x-icons name="activity" class="w-5 h-5" />
                                    @else
                                        <x-icons name="bell" class="w-5 h-5" />
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 gap-y-1">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[0.65rem] font-semibold uppercase tracking-wide {{ $isActivity ? 'bg-primary/10 text-primary' : 'bg-accent/10 text-accent' }}">
                                            {{ $displayType }}
                                        </span>
                                        @if ($postedAt)
                                            <time class="text-xs text-primary/45"
                                                datetime="{{ $postedAt }}">{{ $postedAt }}</time>
                                        @endif
                                    </div>
                                    @if ($title)
                                        <h3 class="mt-2 text-base font-semibold text-primary leading-snug">
                                            {{ $title }}
                                        </h3>
                                    @endif
                                    @if ($body)
                                        <div class="mt-2 text-sm text-primary/80">
                                            {{ $body }}
                                        </div>
                                    @endif
                                    @if ($post->attachments->isNotEmpty())
                                        <div class="mt-3 space-y-1.5">
                                            @foreach ($post->attachments as $attachment)
                                                @php
                                                    $isImage = str_starts_with($attachment->mime_type, 'image/');
                                                    $isPdf = $attachment->mime_type === 'application/pdf';
                                                    $size = number_format($attachment->size / 1024, 1) . ' KB';
                                                @endphp

                                                <div
                                                    class="flex items-center gap-3 px-3 py-2 rounded-lg border border-secondary bg-gray-50">
                                                    <div
                                                        class="w-8 h-8 rounded-lg bg-secondary flex items-center justify-center shrink-0">
                                                        <x-icons name="document" class="w-4 h-4 text-accent" />
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-primary truncate">
                                                            {{ $attachment->name }}</p>
                                                        <p class="text-xs text-primary/50">{{ $size }}</p>
                                                    </div>
                                                    <div class="flex items-center gap-1 shrink-0">
                                                        @if ($isImage || $isPdf)
                                                            <a href="{{ Storage::url($attachment->path) }}"
                                                                target="_blank"
                                                                class="p-1.5 rounded-lg text-primary/60 hover:bg-secondary hover:text-primary transition-colors"
                                                                title="Preview">
                                                                <x-icons name="eye" class="w-4 h-4" />
                                                            </a>
                                                        @endif
                                                        <a href="{{ route('classes.posts.attachment.download', $attachment->id) }}"
                                                            class="p-1.5 rounded-lg text-primary/60 hover:bg-secondary hover:text-primary transition-colors"
                                                            title="Download">
                                                            <x-icons name="download" class="w-4 h-4" />
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if ($isActivity && $dueAt)
                                        <p
                                            class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-primary bg-secondary/80 rounded-lg px-2.5 py-1.5">
                                            <x-icons name="clock" class="w-3.5 h-3.5" />
                                            Due {{ $dueAt }}
                                        </p>
                                    @endif

                                    <div class="flex items-center justify-between gap-4">
                                        @if ($author)
                                            <p class="mt-3 text-xs text-primary/45">Posted by {{ $author }}</p>
                                        @endif
                                        <div class="flex items-center gap-3">
                                            <button
                                                onclick="openEditModal({{ $post->id }}, {{ json_encode($post->title) }}, {{ json_encode($post->body) }}, {{ json_encode($post->type) }}, {{ json_encode($post->due_at ? $post->due_at->format('Y-m-d\TH:i') : '') }})"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-primary hover:bg-primary/10">
                                                <x-icons name="edit" class="w-4 h-4" />
                                            </button>

                                            <form action="{{ route('classes.posts.destroy', ['post' => $post->id]) }}"
                                                method="post" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg text-primary hover:bg-primary/10">
                                                    <x-icons name="trash" class="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </article>
                    </li>
                @empty
                    <li>
                        <div
                            class="rounded-xl border-2 border-dashed border-secondary bg-white/80 px-8 py-14 text-center">
                            <div
                                class="mx-auto w-14 h-14 rounded-full bg-secondary flex items-center justify-center text-primary/40 mb-4">
                                <x-icons name="feed" class="w-7 h-7" />
                            </div>
                            <p class="text-base font-semibold text-primary">No posts yet</p>
                            <p class="mt-2 text-sm text-primary/55 max-w-sm mx-auto">When you publish announcements or
                                activities, they will appear here for students.</p>
                        </div>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>

    <!-- Edit Post Modal -->
    <div id="editModal" class="fixed inset-0 bg-gray-900/50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-5 py-4 border-b border-secondary/80 bg-secondary/30 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <x-icons name="edit" class="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-primary">Edit post</h2>
                            <p class="text-xs text-primary/55">Update the class post details and save your changes.</p>
                        </div>
                    </div>
                    <button onclick="closeEditModal()" class="text-primary/70 hover:text-primary">
                        <x-icons name="x" class="w-5 h-5" />
                    </button>
                </div>

                <form id="editForm" class="p-5 space-y-4" method="post">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="class_id" value="{{ $schoolClass->id ?? old('class_id') }}" />

                    <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                        <div class="flex-1 min-w-0">
                            <label for="modal_post_type"
                                class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Post
                                type</label>
                            <div class="relative">
                                <select id="modal_post_type" name="post_type"
                                    class="w-full appearance-none bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 focus:border-accent/30 text-sm">
                                    <option value="announcement">Announcement</option>
                                    <option value="activity">Activity / Assignment</option>
                                    <option value="material">Material</option>
                                </select>
                                <x-icons name="chevron-down"
                                    class="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <label for="modal_due_at"
                                class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Due
                                (activities)</label>
                            <input type="datetime-local" id="modal_due_at" name="due_at"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm" />
                        </div>
                    </div>

                    <div>
                        <label for="modal_post_title"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Title</label>
                        <input type="text" id="modal_post_title" name="title" placeholder="Short headline"
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35" />
                    </div>

                    <div>
                        <label for="modal_post_body"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Details</label>
                        <textarea id="modal_post_body" name="body" rows="5" required
                            placeholder="Write your announcement or activity instructions for the class…"
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-3 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35 resize-y min-h-[120px]"></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
                        <button type="button" onclick="closeEditModal()"
                            class="px-6 py-2.5 rounded-lg border border-gray-200 text-primary hover:bg-gray-50 transition-colors font-medium text-sm">
                            Cancel
                        </button>
                        <button type="submit"
                            class="sm:ml-auto shrink-0 bg-primary text-white px-6 py-2.5 rounded-lg hover:bg-accent/90 transition-colors font-medium text-sm shadow-sm">
                            Update post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(postId, title, body, type, dueAt) {
            document.getElementById('editForm').action = `/classes/posts/${postId}`;
            document.getElementById('modal_post_title').value = title;
            document.getElementById('modal_post_body').value = body;
            const typeValue = type.toLowerCase().includes('activity') ? 'activity' : type.toLowerCase().replace(' ', '');
            document.getElementById('modal_post_type').value = typeValue;
            document.getElementById('modal_due_at').value = dueAt;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        function previewFiles(input, listId) {
            const list = document.getElementById(listId);
            list.innerHTML = '';

            Array.from(input.files).forEach(file => {
                const size = (file.size / 1024).toFixed(1) + ' KB';
                const li = document.createElement('li');
                li.className =
                    'flex items-center gap-2 text-sm text-primary/70 px-2 py-1 rounded-lg bg-gray-50 border border-secondary';
                li.innerHTML = `
            <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 002.828 2.828L18 9.828A4 4 0 0012.172 4L5.586 10.586a6 6 0 008.485 8.485L20 13"/>
            </svg>
            <span class="truncate flex-1">${file.name}</span>
            <span class="text-xs text-primary/40 shrink-0">${size}</span>
        `;
                list.appendChild(li);
            });
        }
    </script>
</x-layout>
