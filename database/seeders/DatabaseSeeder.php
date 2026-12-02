<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Демо-аккаунты. В рабочей системе создайте своих: php artisan teacher:create */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'teacher@example.com'],
            ['name' => 'Преподаватель Демо', 'password' => 'password', 'role' => 'teacher']);
        User::updateOrCreate(['email' => 'student@example.com'],
            ['name' => 'Студент Демо', 'password' => 'password', 'role' => 'student', 'group_name' => 'ИС-21']);
    }
}
