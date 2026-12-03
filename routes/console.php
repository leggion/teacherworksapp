<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// php artisan teacher:create "Иванова Анна" ivanova секретный_пароль
Artisan::command('teacher:create {name} {login} {password}', function (string $name, string $login, string $password) {
    \App\Models\User::updateOrCreate(['login' => mb_strtolower($login)], ['name' => $name, 'password' => $password, 'role' => 'teacher']);
    $this->info("Преподаватель {$login} создан.");
})->purpose('Создать аккаунт преподавателя');

