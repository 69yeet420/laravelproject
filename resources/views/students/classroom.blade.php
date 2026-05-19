<x-layout title="{{ $class->name ?? 'Classroom' }}">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Student</span>
            </div>
        </div>

        @php
            $classId = $class->id ?? null;
            $classQuery = $classId ? ['class_id' => $classId] : [];
        @endphp

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('student.dashboard') }}" icon="home">Home</x-nav-link>

            <x-nav-link href="{{ route('student.classroom', $classId) }}" icon="feed">Class Feed</x-nav-link>

            <x-nav-link href="{{ route('student.class-files', $classQuery) }}" icon="activity">Class Files</x-nav-link>

            <x-nav-link href="{{ route('student.assigned-activity', $classQuery) }}" icon="folder">Assigned
                Activities</x-nav-link>

            <x-nav-link href="{{ route('student.dashboard') }}" icon="calendar">Class Calendar</x-nav-link>
        </nav>

        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    {{-- Breadcrumb Bar --}}
    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('student.classes') }}" class="hover:text-accent transition-colors">My Classes</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70">{{ $class->code ?? '' }}</span>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Class Feed</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Announcements, activities, and materials posted by your teacher.</p>
    </div>

    {{-- Class Banner --}}
    <div class="mx-6 mt-6 rounded-xl overflow-hidden shadow-lg border border-secondary"
        style="height: 200px; background: linear-gradient(135deg, #4c060d, #7a1f2b, #9c4b5d); position: relative;">
        <div class="absolute bottom-0 left-0 right-0 px-6 py-5 bg-gradient-to-t from-black/50 to-transparent">
            <h2 class="text-white text-2xl font-bold">{{ $class->name ?? 'Class Name' }}</h2>
            <p class="text-white/70 text-sm mt-1">{{ $class->code ?? '' }} · Section {{ $class->section ?? 'TBA' }}</p>
        </div>
    </div>

    <div class="flex flex-col items-center px-6 py-8 w-full">

        {{-- Feed Posts --}}
        <section class="w-full max-w-2xl" aria-label="Class Feed">
            <ul class="space-y-5">
                @forelse ($feedPosts ?? [] as $post)
                    @php
                        $isActivity = str_contains(strtolower($post->type ?? ''), 'activity');
                        $isMaterial = str_contains(strtolower($post->type ?? ''), 'material');
                        $dueAt = $post->due_at ? $post->due_at->format('M d, Y · g:i A') : null;
                        $author =
                            $post->author ??
                            ($post->teacher->first_name ?? '') . ' ' . ($post->teacher->last_name ?? '');
                    @endphp

                    <li>
                        <article class="rounded-xl border border-secondary bg-white shadow-lg overflow-hidden">
                            {{-- Post Header --}}
                            <div
                                class="px-5 py-4 border-b border-secondary/80 bg-secondary/30 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-lg flex items-center justify-center text-primary
                                        @if ($isActivity) bg-accent/10 @elseif ($isMaterial) bg-green-100 @else bg-primary/10 @endif">
                                        @if ($isActivity)
                                            <x-icons name="document" class="w-5 h-5 text-accent" />
                                        @elseif ($isMaterial)
                                            <x-icons name="book" class="w-5 h-5 text-green-600" />
                                        @else
                                            <x-icons name="feed" class="w-5 h-5" />
                                        @endif
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-primary capitalize">
                                            {{ $post->type ?? 'Announcement' }}
                                        </h2>
                                        <p class="text-xs text-primary/55">
                                            {{ $post->created_at->format('M d, Y · g:i A') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Post Body --}}
                            <div class="p-5">
                                @if ($post->title)
                                    <h3 class="text-lg font-bold text-primary mb-2">{{ $post->title }}</h3>
                                @endif

                                <p class="text-sm text-primary/70 leading-relaxed whitespace-pre-line">
                                    {{ $post->body }}</p>

                                {{-- Attachments --}}
                                @if ($post->attachments && $post->attachments->isNotEmpty())
                                    <div class="mt-4 space-y-2">
                                        @foreach ($post->attachments as $attachment)
                                            @php
                                                $ext = strtolower(pathinfo($attachment->name, PATHINFO_EXTENSION));
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                $isPdf = $ext === 'pdf';
                                                $size = number_format($attachment->size / 1024, 1) . ' KB';
                                            @endphp
                                            <div
                                                class="flex items-center justify-between gap-3 rounded-lg border border-secondary bg-secondary/20 px-3 py-2.5">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <div
                                                        class="w-8 h-8 rounded-lg bg-secondary flex items-center justify-center shrink-0">
                                                        <x-icons name="document" class="w-4 h-4 text-accent" />
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-medium text-primary truncate">
                                                            {{ $attachment->name }}</p>
                                                        <p class="text-xs text-primary/50">{{ $size }}</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-1 shrink-0">
                                                    @if ($isImage || $isPdf)
                                                        <a href="{{ Storage::url($attachment->path) }}" target="_blank"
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

                                {{-- Due date badge --}}
                                @if ($isActivity && $dueAt)
                                    <p
                                        class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-primary bg-secondary/80 rounded-lg px-2.5 py-1.5">
                                        <x-icons name="clock" class="w-3.5 h-3.5" />
                                        Due {{ $dueAt }}
                                    </p>
                                @endif

                                {{-- Author --}}
                                @if ($author)
                                    <p class="mt-3 text-xs text-primary/45">Posted by {{ trim($author) }}</p>
                                @endif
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
                            <p class="text-base font-semibold text-primary">No Posts Yet</p>
                            <p class="mt-2 text-sm text-primary/55 max-w-sm mx-auto">
                                Your teacher hasn't posted anything yet. Check back later for announcements and
                                activities.
                            </p>
                        </div>
                    </li>
                @endforelse
            </ul>
        </section>

    </div>
</x-layout>
