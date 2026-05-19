<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Teacher extends Model
{
    use Notifiable;

    protected $table = 'teachers';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'middle_name',
        'contact_number',
    ];

    // ─── Portal-side relationships ────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Classes assigned to this teacher in the portal (SchoolClass).
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    // ─── Admin-side relationships ─────────────────────────────────────────────

    /**
     * Admin-managed Subjects assigned to this teacher.
     * When the admin assigns/removes a subject on the Faculty page,
     * it updates this relationship directly on the portal Teacher.
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject', 'teacher_id', 'subject_id')
            ->withTimestamps();
    }

    /**
     * Departments this teacher belongs to.
     */
    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_teacher', 'teacher_id', 'department_id')
            ->withTimestamps();
    }

    // ─── Notifications (portal) ───────────────────────────────────────────────

    public function notifications()
    {
        return $this->morphMany(AppNotification::class, 'notifiable')
            ->orderBy('created_at', 'desc');
    }

    public function unreadNotifications()
    {
        return $this->morphMany(AppNotification::class, 'notifiable')
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc');
    }

    public function newDatabaseNotification(array $values)
    {
        return new AppNotification($values);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Full name accessor used by both admin views and portal views.
     * The admin faculty blade uses $faculty->name and $faculty->email —
     * these are proxied below via the user relationship.
     */
    public function getNameAttribute(): string
    {
        return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}");
    }

    /**
     * Email accessor — lets admin views use $faculty->email
     * without knowing it actually lives on the User record.
     */
    public function getEmailAttribute(): string
    {
        return $this->user?->email ?? '';
    }
}