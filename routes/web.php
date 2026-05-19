<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Teacher\FacultyController;
use App\Http\Controllers\Teacher\GradeController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\StudentGradeController;
use App\Http\Controllers\Admin\AdminGradeController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════════════════════════════
// Public
// ══════════════════════════════════════════════════════════════════

Route::get('/', fn() => view('welcome'));

// ══════════════════════════════════════════════════════════════════
// Auth
// ══════════════════════════════════════════════════════════════════

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// ══════════════════════════════════════════════════════════════════
// Notifications  (teachers + admins share this via getNotifiable())
// ══════════════════════════════════════════════════════════════════

Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/fetch', [NotificationController::class, 'fetch'])->name('fetch');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
});

// ══════════════════════════════════════════════════════════════════
// Faculty / Teacher
// ══════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:teacher'])->group(function () {

    // ── Faculty dashboard & top-level pages ───────────────────────
    Route::get('/faculty/dashboard', FacultyController::class)->name('faculty.dashboard');
    Route::get('/faculty/classes', [ClassesController::class, 'index'])->name('faculty.classes');
    Route::get('/faculty/grades', fn() => redirect()->route('faculty.classes'))->name('faculty.grades');
    Route::get('/faculty/schedule', [FacultyController::class, 'schedule'])->name('faculty.schedule');

    // File download from faculty dashboard
    Route::get('/faculty/files/{file}/download', [FacultyController::class, 'download'])
        ->name('faculty.files.download');

    // ── Class feed & posts ────────────────────────────────────────
    Route::get('/classes/index', [ClassesController::class, 'feed'])->name('classes.index');
    Route::post('/classes/index', [ClassesController::class, 'storePost'])->name('classes.index.store');

    Route::get('/classes/posts/{post}/edit', [ClassesController::class, 'editPost'])->name('classes.posts.edit');
    Route::patch('/classes/posts/{post}', [ClassesController::class, 'updatePost'])->name('classes.posts.update');
    Route::delete('/classes/posts/{post}', [ClassesController::class, 'destroyPost'])->name('classes.posts.destroy');
    Route::get(
        '/classes/posts/attachments/{attachment}/download',
        [ClassesController::class, 'downloadAttachment']
    )->name('classes.posts.attachment.download');

    // ── Class sub-pages ───────────────────────────────────────────
    Route::get('/classes/students', [ClassesController::class, 'students'])->name('classes.students');
    Route::get('/classes/files', [ClassesController::class, 'classFiles'])->name('classes.files');
    Route::post('/classes/files', [ClassesController::class, 'storeClassFile'])->name('classes.files.store');
    Route::delete('/classes/files/{file}', [ClassesController::class, 'destroyClassFile'])->name('classes.files.destroy');

    // ── Activities ────────────────────────────────────────────────
    Route::get('/classes/assigned-activity', [ClassesController::class, 'assignedActivity'])->name('classes.assigned-activity');
    Route::get('/classes/new-activity', [ClassesController::class, 'newActivity'])->name('classes.new-activity');
    Route::post('/classes/new-activity', [ClassesController::class, 'storeActivity'])->name('classes.new-activity.store');
    Route::patch('/classes/activity/{activity}/reschedule', [ClassesController::class, 'rescheduleActivity'])->name('classes.activity.reschedule');
    Route::delete('/classes/activity/{activity}', [ClassesController::class, 'destroyActivity'])->name('classes.activity.destroy');
    Route::get('/classes/activity/{activity}/analytics', [ClassesController::class, 'analyticsActivity'])->name('classes.activity.analytics');
    Route::get('/classes/activity/{activity}/export', [ClassesController::class, 'exportActivity'])->name('classes.activity.export');

    // ── Attendance ────────────────────────────────────────────────
    Route::get(
        '/classes/{schoolClass}/attendance',
        [AttendanceController::class, 'index']
    )->name('classes.attendance');
    Route::post(
        '/classes/{schoolClass}/attendance',
        [AttendanceController::class, 'store']
    )->name('attendance.store');
    Route::post(
        '/classes/{schoolClass}/attendance/date',
        [AttendanceController::class, 'addDate']
    )->name('attendance.addDate');
    Route::post(
        '/classes/{schoolClass}/attendance/date/{date}/delete',
        [AttendanceController::class, 'deleteDate']
    )->name('attendance.deleteDate');
    Route::get(
        '/classes/{schoolClass}/attendance/print-summary',
        [AttendanceController::class, 'printSummary']
    )->name('attendance.printSummary');

    // ── Grades ────────────────────────────────────────────────────
    Route::prefix('teacher/grades')->name('teacher.grades.')->group(function () {
        Route::get('/{classId}', [GradeController::class, 'show'])->name('show');
        Route::post('/{classId}/upload', [GradeController::class, 'upload'])->name('upload');
        Route::post('/{classId}/submit', [GradeController::class, 'submit'])->name('submit');
        Route::post('/{classId}/edit-request', [GradeController::class, 'editRequest'])->name('editRequest');
        Route::get('/{classId}/download-template', [GradeController::class, 'downloadTemplate'])->name('downloadTemplate');
        Route::get('/{classId}/download-list', [GradeController::class, 'downloadList'])->name('downloadList');
        Route::get('/{classId}/history/{term}', [GradeController::class, 'fileHistory'])->name('fileHistory');
    });
});

// ══════════════════════════════════════════════════════════════════
// Student
// ══════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/classes', [StudentController::class, 'classes'])->name('classes');
    Route::get('/classroom/{class}', [StudentController::class, 'classroom'])->name('classroom');
    Route::get('/schedule', [StudentController::class, 'schedule'])->name('schedule');
    Route::get('/grades', [StudentGradeController::class, 'index'])->name('grades');

    // Classroom sub-pages
    Route::get('/class-files', [StudentController::class, 'classFiles'])->name('class-files');
    Route::get('/assigned-activity', [StudentController::class, 'assignedActivity'])->name('assigned-activity');

});

// ══════════════════════════════════════════════════════════════════
// Admin
// ══════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Students
    Route::get('/students', [AdminController::class, 'showStudents'])->name('students.index');
    Route::post('/student/store', [AdminController::class, 'storeStudent'])->name('student.store');

    // Faculty
    Route::get('/faculties', [AdminController::class, 'showFaculties'])->name('faculties.index');
    Route::post('/faculty/store', [AdminController::class, 'storeFaculty'])->name('faculty.store');

    // Subjects
    Route::get('/subjects', [AdminController::class, 'showSubjects'])->name('subjects.index');
    Route::post('/subject/store', [AdminController::class, 'storeSubject'])->name('subject.store');
    Route::put('/subject/update/{id}', [AdminController::class, 'updateSubject'])->name('subject.update');

    // Courses/Departments
    Route::get('/courses', [AdminController::class, 'showCourses'])->name('courses.index');
    Route::post('/course/store', [AdminController::class, 'storeCourse'])->name('course.store');

    // Users
    Route::get('/users', [AdminController::class, 'showUsers'])->name('users.index');
    Route::post('/user/store', [AdminController::class, 'storeUserAccount'])->name('user.store');
    Route::put('/user/update/{id}', [AdminController::class, 'updateUser'])->name('user.update');

    // Posts
    Route::post('/post/store', [AdminController::class, 'storePost'])->name('post.store');

    // Grade Management (your existing module)
    Route::get('/grades', [AdminGradeController::class, 'index'])->name('grades.index');
    Route::post('/grades/approve/{id}', [AdminGradeController::class, 'approveUpload'])->name('grades.approveUpload');
    Route::post('/grades/edit-request/approve/{id}', [AdminGradeController::class, 'approveEditRequest'])->name('grades.approveEditRequest');
    Route::post('/grades/edit-request/deny/{id}', [AdminGradeController::class, 'denyEditRequest'])->name('grades.denyEditRequest');
});