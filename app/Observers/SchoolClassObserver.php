<?php

namespace App\Observers;

use App\Models\SchoolClass;

class SchoolClassObserver
{
    /**
     * Handle the SchoolClass "created" event.
     */
    public function created(SchoolClass $schoolClass): void
    {
        //
    }

    /**
     * Handle the SchoolClass "updated" event.
     */
    public function updated(SchoolClass $schoolClass): void
    {
        //
    }

    /**
     * Handle the SchoolClass "deleted" event.
     */
    public function deleted(SchoolClass $schoolClass): void
    {
        //
    }

    /**
     * Handle the SchoolClass "restored" event.
     */
    public function restored(SchoolClass $schoolClass): void
    {
        //
    }

    /**
     * Handle the SchoolClass "force deleted" event.
     */
    public function forceDeleted(SchoolClass $schoolClass): void
    {
        //
    }
}
