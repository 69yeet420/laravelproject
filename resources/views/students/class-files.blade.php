@php
    use Illuminate\Support\Facades\Storage;
@endphp
<x-layout title="Class Files">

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

    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('student.classes') }}" class="hover:text-accent transition-colors">My Classes</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70">{{ $class->code ?? '' }}</span>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Class Files</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Files shared by your teacher for preview and download.</p>
    </div>

    <div class="px-6 pt-6 pb-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-4">
            <h2 class="text-2xl font-bold text-accent/80">Shared Files</h2>
            {{-- No upload controls for students --}}
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-secondary/30">
            <table class="min-w-full divide-y divide-secondary/20">
                <thead class="bg-secondary/10">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider">
                            File
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                            Uploaded
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                            Size
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-right text-xs font-semibold text-primary/70 uppercase tracking-wider whitespace-nowrap">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-secondary/10 bg-white">
                    @forelse ($classFiles as $file)
                        @php
                            $name = $file->name;
                            $url = Storage::url($file->path);
                            $uploaded = $file->created_at->format('M j, Y');
                            $size = $file->size ? number_format($file->size / 1024, 1) . ' KB' : '—';
                        @endphp
                        <tr class="hover:bg-primary/5">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span
                                        class="shrink-0 w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                                        <x-icons name="document" class="w-4 h-4" />
                                    </span>
                                    <span class="text-sm font-medium text-primary truncate"
                                        title="{{ $name }}">{{ $name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-primary/70">
                                {{ $uploaded ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-primary/70">
                                {{ $size ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                {{-- Students can only preview and download, not delete --}}
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-primary/20 text-primary hover:bg-primary/10">
                                        Preview
                                    </a>
                                    <a href="{{ $url }}" download
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-primary text-white hover:bg-primary/90">
                                        Download
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-primary/55">
                                No files have been shared for this class yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
