<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassActivityQuestions extends Model
{
    protected $fillable = [
        'activity_id',
        'question',
        'type',
        'choices',
        'correct_answer',
        'order',
    ];

    protected $casts = [
        'choices' => 'array',
    ];
}
