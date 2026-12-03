<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

/** Группы и список студентов. Отмечаться на паре могут только студенты из списка группы. */
class GroupController extends Controller
{
    public function index()
    {
        return view('teacher.groups.index', [
            'groups' => Group::withCount('students')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:50', 'unique:groups,name']],
            ['name.unique' => 'Такая группа уже есть.']);
        $group = Group::create($data);

        return redirect()->route('teacher.groups.show', $group);
    }

    public function show(Group $group)
    {
        return view('teacher.groups.show', ['group' => $group, 'students' => $group->students()->get()]);
    }

    /** Добавить студентов: по одному ФИО в строке (можно скопировать столбец из Excel). */
    public function addStudents(Request $request, Group $group)
    {
        $request->validate(['names' => ['required', 'string', 'max:20000']]);
        $names = collect(preg_split('/\r\n|\r|\n/', $request->names))
            ->map(fn ($n) => trim(preg_replace('/\s+/u', ' ', preg_replace('/^\d+[\.\)]?\s*|[;,\t].*$/u', '', $n))))
            ->filter()->unique();

        $existing = $group->students()->pluck('name')->map(fn ($n) => mb_strtolower($n));
        $added = 0;
        foreach ($names as $name) {
            if ($existing->contains(mb_strtolower($name))) {
                continue;
            }
            $password = User::makePassword();
            User::create([
                'name' => mb_substr($name, 0, 100),
                'login' => User::makeLogin($name),
                'password' => $password,
                'initial_password' => $password,
                'role' => 'student',
                'group_id' => $group->id,
            ]);
            $added++;
        }

        return back()->with('status', "Добавлено студентов: {$added}. Раздайте им логины и пароли (кнопка «Распечатать»).");
    }

    public function resetPassword(Group $group, User $student)
    {
        abort_unless($student->group_id === $group->id && $student->role === 'student', 404);
        $password = User::makePassword();
        $student->forceFill(['password' => $password, 'initial_password' => $password])->save();

        return back()->with('status', "Новый пароль для {$student->name}: {$password}");
    }

    public function removeStudent(Group $group, User $student)
    {
        abort_unless($student->group_id === $group->id && $student->role === 'student', 404);
        $student->delete();

        return back()->with('status', "{$student->name} удалён(а) из списка.");
    }

    /** Карточки с логинами и паролями, чтобы распечатать и раздать. */
    public function print(Group $group)
    {
        return view('teacher.groups.print', ['group' => $group, 'students' => $group->students()->get(),
            'url' => \App\Support\QrToken::baseUrl()]);
    }
}
