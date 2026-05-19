<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassPostAttachment extends Model
{
    protected $fillable = [
        'class_post_id',
        'name',
        'path',
        'mime_type',
        'size'
    ];
}
