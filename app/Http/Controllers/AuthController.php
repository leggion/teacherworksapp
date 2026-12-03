<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (SetupController::needed()) {
            return redirect()->route('setup');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        $data['login'] = mb_strtolower(trim($data['login']));

        if (! Auth::attempt($data, true)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль.'])->onlyInput('login');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showPassword()
    {
        return view('auth.password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $request->user()->forceFill(['password' => $request->password, 'initial_password' => null])->save();

        return redirect()->route($request->user()->isTeacher() ? 'teacher.lessons.index' : 'student.lessons.index')
            ->with('status', 'Пароль изменён.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function home(Request $request)
    {
        return $request->user()->isTeacher()
            ? redirect()->route('teacher.lessons.index')
            : redirect()->route('student.lessons.index');
    }
}
