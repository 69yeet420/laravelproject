<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassPost extends Model
{
    protected $table = 'class_posts';

    protected $fillable = [
        'class_id',
        'type',
        'title',
        'body',
        'status',
        'author',
        'due_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attachments()
    {
        return $this->hasMany(ClassPostAttachment::class);
    }
}
