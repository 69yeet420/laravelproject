<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeUpload extends Model
{
    protected $table = 'grade_uploads';

    protected $fillable = [
        'class_id',
        'uploaded_by',
        'term',
        'file_path',
        'original_filename',
        'grades_json',
        'status',
        'submitted_at',
        'approved_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function classRoom()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Decode grades JSON into array
    public function getGradesAttribute(): array
    {
        return $this->grades_json ? json_decode($this->grades_json, true) : [];
    }

    public function isSubmitted(): bool
    {
        return in_array($this->status, ['submitted', 'approved']);
    }
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    // Dagdag mo ito sa dulo ng Model file
    public function canBeEditedBy(int $teacherId): bool
    {
        if ($this->status !== 'approved') {
            return true;
        }

        return \App\Models\GradeEditRequest::where('class_id', $this->class_id)
            ->where('teacher_id', $teacherId)
            ->where('term', $this->term)
            ->where('status', 'approved')
            ->exists();
    }
}
