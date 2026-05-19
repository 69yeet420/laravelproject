<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification;

class AppNotification extends DatabaseNotification
{
    protected $table = 'app_notifications';
}
