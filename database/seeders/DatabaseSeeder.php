<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Teacher account
        $teacherUser = User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'role' => User::ROLE_TEACHER,
        ]);
        Teacher::create(['user_id' => $teacherUser->id]);

        // Student account
        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'role' => User::ROLE_STUDENT,
        ]);

        // Admin account
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
