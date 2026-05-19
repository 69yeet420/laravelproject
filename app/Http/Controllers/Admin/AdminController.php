<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\GradeUpload;
use App\Models\AdminPost;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // =========================================================================
    // DASHBOARD
    // =========================================================================

    public function dashboard()
    {
        $studentCount = Student::count();
        $facultyCount = Teacher::count();
        $subjectCount = Subject::count();
        $userCount = User::count();

        $monthlyStudentAccounts = array_fill(0, 12, 0);

        $studentsPerMonth = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('role', User::ROLE_STUDENT)
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        foreach ($studentsPerMonth as $row) {
            $index = intval($row->month) - 1;
            if ($index >= 0 && $index <= 11) {
                $monthlyStudentAccounts[$index] = $row->total;
            }
        }

        $recentPosts = AdminPost::latest()->take(3)->get();
        $pendingGradeCount = GradeUpload::where('status', 'submitted')->count();

        return view('admin.dashboard', compact(
            'studentCount',
            'facultyCount',
            'subjectCount',
            'userCount',
            'monthlyStudentAccounts',
            'recentPosts',
            'pendingGradeCount',
        ));
    }

    // =========================================================================
    // STUDENTS
    // =========================================================================

    public function showStudents()
    {
        $students = Student::with('subjects')->get();
        $subjects = Subject::orderBy('subject_code')->get();

        // Users with role=student that don't have a Student profile yet
        $linkedStudentUserIds = Student::pluck('user_id');
        $availableStudentUsers = User::where('role', 'student')
            ->whereNotIn('id', $linkedStudentUserIds)
            ->orderBy('name')
            ->get();

        return view('admin.students', compact('students', 'subjects', 'availableStudentUsers'));
    }

    /**
     * Creates a User account (role=student) AND a linked Student profile together —
     * same pattern as storeFaculty(). Email lives on users, not students.
     */
    public function storeStudent(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'address' => 'required|string|max:500',
            'contact_number' => 'required|string|max:50',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ]);

        $user = User::findOrFail($request->user_id);
        abort_if($user->role !== 'student', 403, 'Selected user is not a student.');
        abort_if(Student::where('user_id', $user->id)->exists(), 422, 'This user already has a student profile.');

        $student = Student::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'contact_number' => $request->contact_number,
            'dob' => $request->dob,
            'address' => $request->address,
        ]);

        $student->subjects()->sync($request->subject_ids ?? []);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student profile created successfully.');
    }

    // =========================================================================
    // FACULTY  
    // =========================================================================

    public function showFaculties()
    {
        $faculties = Teacher::with([
            'user',
            'subjects' => fn($q) => $q->orderBy('subject_code'),
        ])->get()->sortBy('name');

        $subjects = Subject::orderBy('subject_code')->get();
        $departments = Department::orderBy('department_name')->get();

        // Users with role=teacher that don't have a Teacher profile yet
        $linkedTeacherUserIds = Teacher::pluck('user_id');
        $availableTeacherUsers = User::where('role', 'teacher')
            ->whereNotIn('id', $linkedTeacherUserIds)
            ->orderBy('name')
            ->get();

        return view('admin.faculty', compact('faculties', 'subjects', 'departments', 'availableTeacherUsers'));
    }

    /**
     * Creates a User account (role=teacher) AND a linked Teacher profile together,
     * so the faculty member can log into the portal immediately after being added.
     */
    public function storeFaculty(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
        ]);

        // Guard: make sure this user is actually a teacher and isn't already linked
        $user = User::findOrFail($request->user_id);
        abort_if($user->role !== 'teacher', 403, 'Selected user is not a teacher.');
        abort_if(Teacher::where('user_id', $user->id)->exists(), 422, 'This user already has a faculty profile.');

        Teacher::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'department' => $request->department,
        ]);

        return redirect()->route('admin.faculties.index')
            ->with('success', 'Faculty profile created successfully.');
    }
    // =========================================================================
    // SUBJECTS  —  teacher_id references teachers.id (portal Teacher)
    // =========================================================================

    public function showSubjects()
    {
        return redirect()->route('admin.faculties.index');
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'subject_code' => 'required|string|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:255',
            'faculty_id' => 'required|exists:teachers,id',
        ]);

        $subject = Subject::create([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

        // Assign teacher via pivot table
        $subject->teachers()->sync([$request->faculty_id]);

        return redirect()->back()->with('success', 'Subject added successfully.');
    }

    public function updateSubject(Request $request, int $id)
    {
        $request->validate([
            'subject_code' => 'required|string|unique:subjects,subject_code,' . $id,
            'subject_name' => 'required|string|max:255',
        ]);

        $subject = Subject::findOrFail($id);
        $subject->update([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

        return redirect()->back()->with('success', 'Subject updated successfully.');
    }

    // =========================================================================
    // DEPARTMENTS / COURSES
    // =========================================================================

    public function showCourses()
    {
        return redirect()->route('admin.faculties.index');
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'department_name' => 'required|string|unique:departments,department_name',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        Department::create([
            'department_name' => $request->department_name,
            'teacher_id' => $request->teacher_id,
        ]);

        return redirect()->back()->with('success', 'Course/Department added successfully.');
    }

    // =========================================================================
    // USERS
    // =========================================================================

    public function showUsers()
    {
        $users = User::orderBy('name')->get();

        return view('admin.users', compact('users'));
    }

    public function storeUserAccount(Request $request)
    {
        $request->validate([
            'role' => 'required|in:admin,teacher,student',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'role' => $request->role,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    public function storeUser(Request $request)
    {
        return $this->storeUserAccount($request);
    }

    public function updateUser(Request $request, int $id)
    {
        $request->validate([
            'role' => 'required|in:admin,teacher,student',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->name = $request->name;
        $user->email = $request->email;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Keep Teacher profile name in sync when editing a teacher's user account
        if ($user->teacher) {
            $parts = explode(' ', trim($request->name), 2);
            $user->teacher->update([
                'first_name' => $parts[0] ?? $request->name,
                'last_name' => $parts[1] ?? '',
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    // =========================================================================
    // ANNOUNCEMENTS / POSTS
    // =========================================================================

    public function storePost(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $post = new AdminPost();
        $post->content = $request->content;
        $post->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Announcement posted successfully.');
    }
}