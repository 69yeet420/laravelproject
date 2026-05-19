<?php

namespace App\Http\Controllers;

use App\Models\ClassPost;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\ClassFile;
use App\Models\ClassActivity;
use App\Models\ClassPostAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ClassesController extends Controller
{
    /**
     * Get the authenticated teacher.
     */
    protected function getAuthenticatedTeacher(): ?Teacher
    {
        return Teacher::where('user_id', auth()->id())->first();
    }

    /**
     * Get the teacher ID.
     */
    protected function getTeacherId(): ?int
    {
        return $this->getAuthenticatedTeacher()?->id;
    }

    /**
     * Get base query scoped to authenticated teacher.
     */
    protected function teacherClassQuery()
    {
        return SchoolClass::query()
            ->when(
                $this->getTeacherId(),
                fn($q) => $q->where('teacher_id', $this->getTeacherId())
            )
            ->orderByDesc('school_year')
            ->orderBy('section')
            ->orderBy('code');
    }

    /**
     * Resolve class section display string.
     */
    protected function resolveClassSection(?SchoolClass $schoolClass): string
    {
        return $schoolClass
            ? sprintf('%s · %s', $schoolClass->name, $schoolClass->section)
            : 'TBA';
    }

    /**
     * Resolve current class based on request or fallback to first available.
     */
    protected function resolveCurrentClass(Request $request): ?SchoolClass
    {
        return $request->filled('class_id')
            ? $this->teacherClassQuery()->whereKey($request->query('class_id'))->first()
            : $this->teacherClassQuery()->first();
    }

    /**
     * Get distinct school years for the authenticated teacher.
     */
    protected function getSchoolYears()
    {
        return SchoolClass::query()
            ->when(
                $this->getTeacherId(),
                fn($q) => $q->where('teacher_id', $this->getTeacherId())
            )
            ->select('school_year')
            ->distinct()
            ->orderByDesc('school_year')
            ->pluck('school_year');
    }

    /**
     * Get distinct sections for the authenticated teacher.
     */
    protected function getSections()
    {
        return SchoolClass::query()
            ->when(
                $this->getTeacherId(),
                fn($q) => $q->where('teacher_id', $this->getTeacherId())
            )
            ->select('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');
    }

    /**
     * Verify teacher owns the class.
     */
    protected function authorizeClassOwnership(SchoolClass $schoolClass): void
    {
        $teacher = $this->getAuthenticatedTeacher();

        if (!$teacher || $schoolClass->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Get common view data.
     */
    protected function getViewData(?SchoolClass $schoolClass = null): array
    {
        if (func_num_args() === 0) {
            $schoolClass = request()->filled('class_id')
                ? $this->teacherClassQuery()->whereKey(request()->query('class_id'))->first()
                : $this->teacherClassQuery()->first();
        }

        return [
            'schoolClass' => $schoolClass,
            'classSection' => $this->resolveClassSection($schoolClass),
        ];
    }

    // ==========================================
    // Type mappings and constants
    // ==========================================

    protected const POST_TYPE_MAP = [
        'announcement' => 'Announcement',
        'activity' => 'Activity/Assignment',
        'material' => 'Material',
    ];

    // ==========================================
    // Faculty listing of all class sections
    // ==========================================

    public function index(Request $request)
    {
        $query = $this->teacherClassQuery();

        // Apply filters
        if ($request->filled('school_year')) {
            $query->where('school_year', (string) $request->query('school_year'));
        }

        if ($request->filled('section')) {
            $query->where('section', (string) $request->query('section'));
        }

        if ($request->filled('search')) {
            $term = '%' . (string) $request->query('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('section', 'like', $term)
                    ->orWhere('school_year', 'like', $term);
            });
        }

        return view('Faculty.classes', [
            'classes' => $query->get(),
            'schoolYears' => $this->getSchoolYears(),
            'sections' => $this->getSections(),
        ]);
    }

    // ==========================================
    // Feed
    // ==========================================

    public function feed(Request $request)
    {
        $schoolClass = $this->resolveCurrentClass($request);
        $feedPosts = $schoolClass
            ? $schoolClass->posts()->with('attachments')->latest()->get()
            : [];

        return view('Classes.index', [
            'feedPosts' => $feedPosts,
            'schoolClass' => $schoolClass,
            'classSection' => $this->resolveClassSection($schoolClass),
        ]);
    }

    // ==========================================
    // Posts
    // ==========================================

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'post_type' => ['required', 'in:announcement,activity,material'],
            'title' => ['required', 'string', 'max:50'],
            'body' => ['required', 'string'],
            'due_at' => ['nullable', 'date'],
            'attachments' => ['sometimes', 'array'],
            'attachments.*' => ['file', 'max:10240'],
        ]);

        $schoolClass = SchoolClass::findOrFail($validated['class_id']);

        DB::transaction(function () use ($validated, $request, $schoolClass) {
            $post = ClassPost::create([
                'class_id' => $schoolClass->id,
                'type' => self::POST_TYPE_MAP[$validated['post_type']],
                'title' => $validated['title'],
                'body' => $validated['body'],
                'status' => 'Active',
                'author' => auth()->user()?->name ?? 'Teacher',
                'due_at' => $validated['due_at'] ?? null,
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $post->attachments()->create([
                        'name' => $file->getClientOriginalName(),
                        'path' => $file->store('post-attachments', 'public'),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            }
        });

        return redirect()->route('classes.index', ['class_id' => $schoolClass->id])
            ->with('status', 'Class post published successfully.');
    }

    public function downloadAttachment(ClassPostAttachment $attachment)
    {
        if (!Storage::disk('public')->exists($attachment->path)) {
            abort(404);
        }

        return Storage::disk('public')->download($attachment->path, $attachment->name);
    }

    public function editPost(ClassPost $post)
    {
        return view('Classes.edit-post', [
            'post' => $post,
            ...$this->getViewData($post->class),
        ]);
    }

    public function updatePost(Request $request, ClassPost $post)
    {
        $validated = $request->validate([
            'post_type' => ['required', 'in:announcement,activity,material'],
            'title' => ['required', 'string', 'max:50'],
            'body' => ['required', 'string'],
            'due_at' => ['nullable', 'date'],
        ]);

        $post->update([
            'type' => self::POST_TYPE_MAP[$validated['post_type']],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'due_at' => $validated['due_at'] ?? null,
        ]);

        return redirect()->route('classes.index', ['class_id' => $post->class_id])
            ->with('status', 'Class post updated successfully.');
    }

    public function destroyPost(ClassPost $post)
    {
        $classId = $post->class_id;
        $post->delete();

        return redirect()->route('classes.index', ['class_id' => $classId])
            ->with('status', 'Class post deleted successfully.');
    }

    // ==========================================
    // Class files
    // ==========================================

    public function students(Request $request)
    {
        return view('Classes.students', $this->getViewData());
    }

    public function classFiles(Request $request)
    {
        $schoolClass = $this->resolveCurrentClass($request);
        $classFiles = $schoolClass ? $schoolClass->files()->latest()->get() : collect();

        return view('Classes.class-files', [
            'classFiles' => $classFiles,
            ...$this->getViewData($schoolClass),
        ]);
    }

    // ==========================================
    // File operations
    // ==========================================

    public function storeClassFile(Request $request)
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'max:10240'],
        ]);

        $schoolClass = SchoolClass::findOrFail($validated['class_id']);
        $this->authorizeClassOwnership($schoolClass);

        foreach ($request->file('files') as $file) {
            ClassFile::create([
                'class_id' => $schoolClass->id,
                'uploaded_by' => auth()->id(),
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('class-files', 'public'),
                'size' => $file->getSize(),
            ]);
        }

        return redirect()->route('classes.files', ['class_id' => $schoolClass->id])
            ->with('status', 'Files uploaded successfully.');
    }

    public function destroyClassFile(ClassFile $file)
    {
        $this->authorizeClassOwnership($file->schoolClass);

        Storage::disk('public')->delete($file->path);

        $classId = $file->class_id;
        $file->delete();

        return redirect()->route('classes.files', ['class_id' => $classId])
            ->with('status', 'File deleted successfully.');
    }

    // ==========================================
    // Activity
    // ==========================================

    public function assignedActivity(Request $request)
    {
        $schoolClass = $this->resolveCurrentClass($request);

        $activities = $schoolClass
            ? $schoolClass->activities()
                ->withCount('questions')
                ->when($request->filled('status'), function ($q) use ($request) {
                    $status = $request->query('status');
                    $now = now();

                    match ($status) {
                        'Draft' => $q->whereNull('starts_at'),
                        'Scheduled' => $q->whereNotNull('starts_at')->where('starts_at', '>', $now),
                        'Active' => $q->whereNotNull('starts_at')
                            ->where('starts_at', '<=', $now)
                            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now)),
                        'Ended' => $q->whereNotNull('ends_at')->where('ends_at', '<', $now),
                        default => null,
                    };
                })
                ->when($request->filled('search'), function ($q) use ($request) {
                    $term = '%' . $request->query('search') . '%';
                    $q->where('title', 'like', $term);
                })
                ->when($request->filled('sort'), function ($q) use ($request) {
                    match ($request->query('sort')) {
                        'starts_at' => $q->orderBy('starts_at'),
                        'ends_at' => $q->orderBy('ends_at'),
                        'title' => $q->orderBy('title'),
                        default => $q->latest(),
                    };
                }, function ($q) {
                    $q->latest();
                })
                ->get()
            : collect();

        return view('Classes.assigned-activity', [
            'assignedActivities' => $activities,
            'currentStatus' => $request->query('status', ''),
            'currentSort' => $request->query('sort', ''),
            'currentSearch' => $request->query('search', ''),
            ...$this->getViewData($schoolClass),
        ]);
    }

    public function newActivity(Request $request)
    {
        return view('Classes.new-activity', $this->getViewData());
    }

    public function storeActivity(Request $request)
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'title' => 'required|string|max:255',
            'activity_type' => 'required|in:quiz,exam',
            'instructions' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'total_points' => 'required|integer|min:0|max:100',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',

            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.type' => 'required|in:multiple_choice,fill_blank,true_false,essay',
            'questions.*.choices' => 'required_if:questions.*.type,multiple_choice|array|size:4',
            'questions.*.choices.*' => 'required_if:questions.*.type,multiple_choice|string',
            'questions.*.correct_answer' => 'required_unless:questions.*.type,essay',
        ]);

        $schoolClass = SchoolClass::findOrFail($validated['class_id']);
        $this->authorizeClassOwnership($schoolClass);

        DB::transaction(function () use ($validated, $schoolClass) {
            $activity = ClassActivity::create([
                'class_id' => $schoolClass->id,
                'title' => $validated['title'],
                'activity_type' => $validated['activity_type'],
                'instructions' => $validated['instructions'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'passing_score' => $validated['passing_score'],
                'total_points' => $validated['total_points'],
                'starts_at' => $validated['starts_at'] ?? null,
                'ends_at' => $validated['ends_at'] ?? null,
            ]);

            foreach ($validated['questions'] as $order => $q) {
                $activity->questions()->create([
                    'question' => $q['question'],
                    'type' => $q['type'],
                    'choices' => $q['type'] === 'multiple_choice' ? $q['choices'] : null,
                    'correct_answer' => $q['correct_answer'] ?? null,
                    'order' => $order,
                ]);
            }
        });

        return redirect()->route('classes.assigned-activity', ['class_id' => $schoolClass->id])
            ->with('success', 'Activity saved successfully.');
    }

    public function rescheduleActivity(Request $request, ClassActivity $activity)
    {
        $this->authorizeClassOwnership($activity->schoolClass);

        $validated = $request->validate([
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $activity->update([
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
        ]);

        return redirect()->route('classes.assigned-activity', ['class_id' => $activity->class_id])
            ->with('success', 'Activity rescheduled successfully.');
    }

    public function destroyActivity(ClassActivity $activity)
    {
        $this->authorizeClassOwnership($activity->schoolClass);

        $classId = $activity->class_id;
        $activity->delete();

        return redirect()->route('classes.assigned-activity', ['class_id' => $classId])
            ->with('success', 'Activity deleted successfully.');
    }

    // ==========================================
    // Activity analytics
    // ==========================================

    public function analyticsActivity(ClassActivity $activity)
    {
        // Simple placeholder so route exists.
        // You can replace this with real analytics later.
        $this->authorizeClassOwnership($activity->schoolClass);

        // Placeholder analytics data (until submissions/grades are implemented)
        $analytics = [
            'totalStudents' => $activity->schoolClass?->students()->count() ?? 0,
            'respondents' => 0,
            'avgScore' => 0,
            'maxScore' => null,
            'minScore' => null,
            'passRate' => 0,
            'passCount' => 0,
            'scoreDistribution' => [],
        ];

        $responses = collect();

        return view('Classes.activity-analytics', [
            'activity' => $activity,
            'analytics' => $analytics,
            'responses' => $responses,
            'classSection' => $activity->schoolClass?->section ?? null,
        ]);

    }

    // ==========================================
    // Activity export (CSV)
    // ==========================================

    public function exportActivity(ClassActivity $activity)
    {
        $this->authorizeClassOwnership($activity->schoolClass);

        $filename = sprintf('activity-%d-export.csv', $activity->id);

        $activity->load('questions');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        // Expected export columns (per request):
        // student, email, score, status, submitted_at, standing
        $columns = [
            'student',
            'email',
            'score',
            'status',
            'submitted_at',
            'standing',
        ];

        $callback = function () use ($activity, $columns) {
            $out = fopen('php://output', 'w');

            // BOM for Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, $columns);

            // NOTE: This app currently doesn't include submissions/grades models
            // in the visible codebase, so we export placeholders for now.
            // Replace this block when you add the student grading/submission relation.
            $students = $activity->schoolClass
                ? $activity->schoolClass->students()->get()
                : collect();

            foreach ($students as $student) {
                // best-effort field names
                $studentName = $student->name ?? ($student->full_name ?? '');
                $studentEmail = $student->email ?? '';

                fputcsv($out, [
                    $studentName,
                    $studentEmail,
                    '',
                    '',
                    '',
                    '',
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ==========================================
    // Attendance
    // ==========================================


    /**
     * Show the attendance page.
     */
    public function attendance()
    {
        return view('Classes.attendance');
    }
}