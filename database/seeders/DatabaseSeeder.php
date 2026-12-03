<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Демо-данные. Своего преподавателя создайте командой: php artisan teacher:create */
    public function run(): void
    {
        User::updateOrCreate(['login' => 'teacher'],
            ['name' => 'Преподаватель Демо', 'password' => 'password', 'role' => 'teacher']);

        $group = Group::firstOrCreate(['name' => 'ИС-21']);
        foreach (['Ахметов Данияр', 'Иванова Мария', 'Сериккызы Айгерим'] as $i => $name) {
            User::updateOrCreate(['login' => 'student'.($i + 1)],
                ['name' => $name, 'password' => 'password', 'initial_password' => 'password', 'role' => 'student', 'group_id' => $group->id]);
        }
    }
}
