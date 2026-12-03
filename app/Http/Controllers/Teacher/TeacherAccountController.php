<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/** Преподаватели колледжа: любой преподаватель может добавить коллегу. */
class TeacherAccountController extends Controller
{
    public function index()
    {
        return view('teacher.teachers', ['teachers' => User::where('role', 'teacher')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'login' => ['required', 'string', 'max:50', 'alpha_dash:ascii', 'unique:users,login'],
            'password' => ['required', 'string', 'min:6'],
        ], ['login.unique' => 'Такой логин уже занят.']);
        User::create(['name' => $data['name'], 'login' => mb_strtolower($data['login']),
            'password' => $data['password'], 'role' => 'teacher']);

        return back()->with('status', "Преподаватель {$data['name']} добавлен. Логин: {$data['login']}");
    }
}
