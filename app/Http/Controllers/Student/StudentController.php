<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Get the authenticated student record, or abort 403 if not found.
     */
    private function getStudent(): Student
    {
        $student = Student::where('user_id', auth()->id())->first();

        abort_if(!$student, 403, 'No student profile is linked to your account.');

        return $student;
    }

    /**
     * Student dashboard.
     */
    public function dashboard()
    {
        $student = $this->getStudent();

        // All enrolled classes for the current semester stats
        $enrolledClasses = $student->classes()->get();

        $activeClassCount = $enrolledClasses->count();

        // Upcoming activities across all classes (active or scheduled, ends_at in the future)
        $pendingActivities = collect();
        foreach ($enrolledClasses as $class) {
            $activities = $class->activities()
                ->whereNotNull('starts_at')
                ->where('ends_at', '>', now())
                ->get();
            $pendingActivities = $pendingActivities->merge($activities);
        }
        $pendingCount = $pendingActivities->count();

        // Latest announcements/posts across all classes
        $classIds = $enrolledClasses->pluck('id');
        $announcements = \App\Models\ClassPost::whereIn('class_id', $classIds)
            ->latest()
            ->take(5)
            ->get();

        $today = now();

        return view('students.dashboard', compact(
            'student',
            'activeClassCount',
            'pendingCount',
            'announcements',
            'today',
        ));
    }

    /**
     * List all classes the student is enrolled in.
     */
    public function classes(Request $request)
    {
        $student = $this->getStudent();

        $query = $student->classes();

        // Filter by school year
        if ($request->filled('school_year')) {
            $query->where('school_year', $request->school_year);
        }

        // Filter by semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Search by code or name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $classes = $query->get();

        // Build list of distinct school years for the filter dropdown
        $schoolYears = $student->classes()
            ->whereNotNull('school_year')
            ->pluck('school_year')
            ->unique()
            ->sortDesc()
            ->values();

        return view('students.classes', compact('classes', 'schoolYears'));
    }

    /**
     * Show the class feed (posts) for a specific enrolled class.
     */
    public function classroom(SchoolClass $class)
    {
        $student = $this->getStudent();

        // Make sure the student is actually enrolled in this class
        abort_unless(
            $student->classes()->where('classes.id', $class->id)->exists(),
            403,
            'You are not enrolled in this class.'
        );

        $feedPosts = $class->posts()
            ->with('attachments')
            ->latest()
            ->get();

        return view('students.classroom', compact('class', 'feedPosts'));
    }

    /**
     * Show the student's grades across all enrolled classes.
     */
    public function grades()
    {
        $student = $this->getStudent();

        $enrollments = $student->classes()->get();

        // Build distinct school years for filter dropdown
        $schoolYears = $enrollments
            ->whereNotNull('school_year')
            ->pluck('school_year')
            ->unique()
            ->sortDesc()
            ->values();

        /*
         * Shape each enrollment into a flat array the grades view expects.
         * The grade columns (prelims_avg, midterms_avg, finals_avg, final_grade,
         * remarks) are placeholders — wire them up to your actual grades table
         * once that module is built.
         */
        $enrolledClasses = $enrollments->map(function (SchoolClass $class) {
            $pivot = $class->pivot; // pivot row from enrollments table

            return [
                'code' => $class->code,
                'name' => $class->name,
                'section' => $class->section ?? 'TBA',
                'school_year' => $class->school_year ?? '',
                'semester' => $class->semester ?? '',
                // Replace nulls below with real grade lookups when ready
                'prelims_avg' => null,
                'midterms_avg' => null,
                'finals_avg' => null,
                'final_grade' => null,
                'remarks' => null,
            ];
        })->all();

        return view('students.grades', compact('enrolledClasses', 'schoolYears'));
    }

    /**
     * Show class files for an enrolled class (read-only for students).
     */
    public function classFiles(Request $request)
    {
        $student = $this->getStudent();

        $classId = $request->query('class_id');
        $class = SchoolClass::findOrFail($classId);

        abort_unless(
            $student->classes()->where('classes.id', $class->id)->exists(),
            403,
            'You are not enrolled in this class.'
        );

        $classFiles = $class->files()->latest()->get();

        return view('students.class-files', compact('class', 'classFiles'));
    }

    /**
     * Show assigned activities for an enrolled class (read-only for students).
     */
    public function assignedActivity(Request $request)
    {
        $student = $this->getStudent();

        $classId = $request->query('class_id');
        $class = SchoolClass::findOrFail($classId);

        abort_unless(
            $student->classes()->where('classes.id', $class->id)->exists(),
            403,
            'You are not enrolled in this class.'
        );

        $activities = $class->activities()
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
                $q->where('title', 'like', '%' . $request->query('search') . '%');
            })
            ->when($request->filled('sort'), function ($q) use ($request) {
                match ($request->query('sort')) {
                    'starts_at' => $q->orderBy('starts_at'),
                    'ends_at' => $q->orderBy('ends_at'),
                    'title' => $q->orderBy('title'),
                    default => $q->latest(),
                };
            }, fn($q) => $q->latest())
            ->get();

        return view('students.assigned-activity', [
            'class' => $class,
            'assignedActivities' => $activities,
            'currentStatus' => $request->query('status', ''),
            'currentSort' => $request->query('sort', ''),
            'currentSearch' => $request->query('search', ''),
        ]);
    }

    /**
     * Show the student's class schedule.
     */
    // public function schedule()
    // {
    //     $student = $this->getStudent();

    //     $schedules = $student->classes()
    //         ->with('schedules')
    //         ->get()
    //         ->pluck('schedules')
    //         ->flatten()
    //         ->sortBy([
    //             fn($a, $b) => array_search($a->day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'])
    //             <=> array_search($b->day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']),
    //             fn($a, $b) => $a->time_start <=> $b->time_start,
    //         ]);

    //     $today = now()->format('l');
    //     $grouped = $schedules->groupBy('day');

    //     return view('students.schedule', compact('schedules', 'grouped', 'today'));
    // }
}