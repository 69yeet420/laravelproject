<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\ClassFile;
use App\Models\GradeUpload;
use App\Models\ClassSchedule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FacultyController extends Controller
{

    public function __invoke()
    {
        $teacher = Teacher::where('user_id', auth()->id())->first();

        // Eager-load everything needed for stats and the documents widget
        $classes = $teacher
            ? $teacher->classes()->with(['files', 'students', 'gradeUploads', 'schedules'])->get()
            : collect();

        // ── Stat 1: Total Students ────────────────────────────────────────────────
        // Sum of enrolled students across all classes (unique per class, not globally)
        $totalStudents = $classes->sum(fn($c) => $c->students->count());

        // ── Stat 2: Active Classes ────────────────────────────────────────────────
        $activeClasses = $classes->count();

        // ── Stat 3: Pending Grades ────────────────────────────────────────────────
        // A term is "pending" when it has no upload yet OR its upload is still in
        // draft/uploaded status (i.e. not yet submitted to admin).
        // Each class has 3 terms → max possible pending = $activeClasses * 3.
        $terms = ['prelims', 'midterms', 'finals'];
        $pendingGrades = 0;
        foreach ($classes as $class) {
            foreach ($terms as $term) {
                $upload = $class->gradeUploads->where('term', $term)->sortByDesc('id')->first();
                $submitted = $upload && in_array($upload->status, ['submitted', 'approved']);
                if (!$submitted) {
                    $pendingGrades++;
                }
            }
        }

        // ── Stat 4: Classes today ─────────────────────────────────────────────────
        $today = now()->format('l'); // e.g. "Monday"
        $classesToday = $classes->filter(
            fn($c) => $c->schedules->where('day', $today)->isNotEmpty()
        )->count();

        // Documents widget (existing)
        $files = $classes->flatMap->files;

        return view('Faculty.dashboard', compact(
            'teacher',
            'classes',
            'files',
            'totalStudents',
            'activeClasses',
            'pendingGrades',
            'classesToday',
        ));
    }

    public function download(ClassFile $file)
    {
        // Adjust the disk and path based on how you store files
        // For example, if files are stored in storage/app/files/
        $filePath = $file->path; // or however your file path is stored

        if (!Storage::disk('public')->exists($filePath)) {
            return back()->with('error', 'File not found.');
        }

        return Storage::disk('public')->download($filePath, $file->name);
    }

    /**
     * Show the faculty dashboard.
     */
    // public function dashboard()
    // {
    //     return view('Faculty.dashboard');
    // }

    /**
     * Show the faculty grades page.
     */
    // public function grades()
    // {
    //     return view('Faculty.grades');
    // }

    /**
     * Show the faculty schedule page.
     */
    public function schedule()
    {
        $teacher = Teacher::where('user_id', auth()->id())->first();

        $schedules = $teacher
            ? $teacher->classes()
                ->with('schedules')
                ->get()
                ->pluck('schedules')
                ->flatten()
                ->sortBy([
                    fn($a, $b) => array_search($a->day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'])
                    <=> array_search($b->day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']),
                    fn($a, $b) => $a->time_start <=> $b->time_start,
                ])
            : collect();

        $today = now()->format('l');
        $grouped = $schedules->groupBy('day');

        return view('Faculty.schedule', compact('schedules', 'grouped', 'today'));
    }
}
