<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'teacher_id',
        'name',
        'code',
        'section',
        'school_year',
        'semester',
        'room',
        'max_students',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(ClassPost::class, 'class_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ClassFile::class, 'class_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ClassActivity::class, 'class_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class, 'class_id');
    }

    // Added for the attendance module
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments', 'class_id', 'student_id')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    // Added for the attendance module
    public function meetings(): HasMany
    {
        return $this->hasMany(ClassMeeting::class, 'class_id');
    }

    // ==========================================
    // Grades
    // ==========================================

    public function gradeUploads(): HasMany
    {
        return $this->hasMany(GradeUpload::class, 'class_id');
    }

    public function gradeUploadForTerm(string $term): ?GradeUpload
    {
        return $this->gradeUploads()
            ->where('term', $term)
            ->latest()
            ->first();
    }

    public function editRequests(): HasMany
    {
        return $this->hasMany(GradeEditRequest::class, 'class_id');
    }

    public function gradeStatus(): string
    {
        $terms = ['prelims', 'midterms', 'finals'];
        $uploaded = $submitted = $approved = 0;
        foreach ($terms as $term) {
            $upload = $this->gradeUploadForTerm($term);
            if (!$upload)
                continue;
            $uploaded++;
            if (in_array($upload->status, ['submitted', 'approved']))
                $submitted++;
            if ($upload->status === 'approved')
                $approved++;
        }
        if ($uploaded === 0)
            return 'not_started';
        if ($approved === 3)
            return 'complete';
        if ($submitted > 0)
            return 'submitted';
        if ($uploaded > 0)
            return 'uploaded';
        return 'partial';
    }
}
