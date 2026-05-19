<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class StudentGradeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student; // Student model via User->student() relationship

        if (!$student) {
            abort(403, 'No student profile linked to your account.');
        }

        // Get all classes this student is enrolled in via the enrollments pivot
        $classes = $student->classes()->with('gradeUploads')->get();

        $enrolledClasses = [];
        $schoolYears = [];

        foreach ($classes as $class) {
            $row = [
                'code' => $class->code,
                'name' => $class->name,
                'section' => $class->section,
                'school_year' => $class->school_year,
                'semester' => $class->semester,
            ];

            $schoolYears[] = $class->school_year;

            // Only show grades from approved uploads
            foreach (['prelims', 'midterms', 'finals'] as $term) {
                $upload = $class->gradeUploads
                    ->where('term', $term)
                    ->where('status', 'approved')
                    ->sortByDesc('created_at')
                    ->first();

                if ($upload && $upload->grades_json) {
                    $grades = json_decode($upload->grades_json, true);

                    // Match by student_number (school ID string) or fallback to name
                    $sid = $student->student_number ?? '';
                    $studentName = trim("{$student->last_name}, {$student->first_name} {$student->middle_name}");

                    $studentGrade = collect($grades)->first(function ($g) use ($sid, $studentName) {
                        return ($sid && $g['id'] === $sid) || $g['name'] === $studentName;
                    });

                    if ($studentGrade) {
                        $row["{$term}_avg"] = $studentGrade['avg'] ?? '—';
                        $row["{$term}_equiv"] = $studentGrade['equiv'] ?? '—';
                        $row['final_grade'] = $studentGrade['final_grade'] ?? '—';
                        $row['final_equiv'] = $studentGrade['final_equiv'] ?? '—';
                        $row['remarks'] = $studentGrade['remarks'] ?? '—';
                    }
                }
            }

            $enrolledClasses[] = $row;
        }

        $schoolYears = array_values(array_unique($schoolYears));
        rsort($schoolYears); // newest first

        // View lives at resources/views/students/grades.blade.php
        return view('students.grades', compact('enrolledClasses', 'schoolYears'));
    }
}