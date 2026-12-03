<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Первый запуск: если преподавателей ещё нет, предлагаем создать первый аккаунт прямо в браузере. */
class SetupController extends Controller
{
    public static function needed(): bool
    {
        return ! User::where('role', 'teacher')->exists();
    }

    public function show()
    {
        abort_unless(self::needed(), 404);

        return view('auth.setup');
    }

    public function store(Request $request)
    {
        abort_unless(self::needed(), 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'login' => ['required', 'string', 'max:50', 'alpha_dash:ascii'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $user = User::create(['name' => $data['name'], 'login' => mb_strtolower($data['login']),
            'password' => $data['password'], 'role' => 'teacher']);
        Auth::login($user, true);

        return redirect()->route('teacher.groups.index')->with('status', 'Аккаунт создан. Теперь добавьте группу и список студентов.');
    }
}
