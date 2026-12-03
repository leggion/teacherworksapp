<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\QrToken;

/**
 * Экран аудитории: его открывают на проекторе или на компьютерах студентов.
 * Когда преподаватель нажимает «Начать отметку», здесь сам появляется QR.
 */
class ScreenController extends Controller
{
    public function show(string $key)
    {
        $teacher = User::where('screen_key', $key)->where('role', 'teacher')->firstOrFail();

        return view('screen', ['key' => $key, 'teacher' => $teacher]);
    }

    public function live(string $key)
    {
        $teacher = User::where('screen_key', $key)->where('role', 'teacher')->firstOrFail();
        $lesson = $teacher->lessons()->whereNotNull('opened_at')->whereNull('closed_at')->latest('opened_at')->first();

        $state = $lesson
            ? QrToken::liveState($lesson) + ['title' => $lesson->title, 'group' => $lesson->group?->name, 'count' => $lesson->attendances()->count()]
            : ['open' => false];

        return response()->json($state)->header('Cache-Control', 'no-store');
    }
}
