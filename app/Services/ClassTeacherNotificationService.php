<?php

namespace App\Services;

use App\Notifications\ClassAssignedNotification;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Notifications\NewClassAssigned;

class ClassTeacherNotificationService
{
    public function assignTeacher(SchoolClass $class, Teacher $teacher)
    {
        $class->update(['teacher_id' => $teacher->id]);

        // Send the notification
        $teacher->notify(new NewClassAssigned($class));
    }
}