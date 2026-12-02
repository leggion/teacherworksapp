<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// php artisan teacher:create "Иванова Анна" anna@college.kz секретный_пароль
Artisan::command('teacher:create {name} {email} {password}', function (string $name, string $email, string $password) {
    \App\Models\User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => 'teacher']);
    $this->info("Преподаватель {$email} создан.");
})->purpose('Создать аккаунт преподавателя');
