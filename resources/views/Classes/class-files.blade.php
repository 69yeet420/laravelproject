@php
    use Illuminate\Support\Facades\Storage;
@endphp
<x-layout title="Class files">

    <x-slot:aside>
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
            <span class="text-accent/70 font-medium">Class files</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Files you share here are visible to students for preview and download.
        </p>
    </div>

    <div class="px-6 pt-6 pb-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-4">
            <h2 class="text-2xl font-bold text-accent/80">Shared files</h2>

            <form method="post" action="{{ route('classes.files.store') }}" enctype="multipart/form-data"
                class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 w-full sm:w-auto">
                @csrf
                <input type="hidden" name="class_id" value="{{ $schoolClass->id }}" />
                <label for="class-files-upload"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-dashed border-primary/30 text-primary/80 hover:bg-primary/5 cursor-pointer text-sm font-medium transition-colors shrink-0">
                    <x-icons name="plus" class="w-4 h-4" />
                    <span>Choose files</span>
                </label>
                <input id="class-files-upload" type="file" name="files[]" multiple required class="sr-only" />

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90 shadow-sm shrink-0">
                    <x-icons name="document" class="w-4 h-4" />
                    Upload files
                </button>
            </form>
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
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('classes.files.destroy', $file) }}"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Delete this file?')"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg border border-primary/20 text-primary hover:bg-primary/10">
                                            <x-icons name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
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
                                No files shared for this class yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
