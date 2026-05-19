<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Admin announcement / post model.
 * Used on the admin dashboard to broadcast school-wide announcements.
 */
class AdminPost extends Model
{
    protected $table = 'admin_posts';

    protected $fillable = [
        'content',
    ];
}
