<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ClassActivityQuestions;

class ClassActivity extends Model
{
    protected $fillable = [
        'class_id',
        'title',
        'activity_type',
        'instructions',
        'duration_minutes',
        'passing_score',
        'total_points',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function questions()
    {
        return $this->hasMany(ClassActivityQuestions::class, 'activity_id')->orderBy('order');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function getStatusAttribute(): string
    {
        $now = now();

        if (is_null($this->starts_at)) {
            return 'Draft';
        }

        if ($now->lt($this->starts_at)) {
            return 'Scheduled';
        }

        if ($now->between($this->starts_at, $this->ends_at)) {
            return 'Active';
        }

        return 'Ended';
    }
}
