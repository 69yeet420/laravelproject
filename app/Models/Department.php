<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'department_name',
        'teacher_id',
    ];

    /**
     * The Teacher who heads this department (nullable).
     */
    public function head(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * All teachers in this department.
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'department_teacher', 'department_id', 'teacher_id')
            ->withTimestamps();
    }
}