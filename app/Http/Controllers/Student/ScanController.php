<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Lesson;
use App\Support\QrToken;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class ScanController extends Controller
{
    /**
     * Шаг 1: студент отсканировал QR. Проверяем, что код свежий, и запоминаем это
     * в сессии на несколько минут, чтобы студент успел войти в аккаунт.
     */
    public function scan(Request $request, Lesson $lesson)
    {
        if (! $lesson->isOpen()) {
            return $this->fail('Отметка не идёт', 'Преподаватель ещё не начал или уже закрыл отметку на этой паре.');
        }
        if (! QrToken::valid($lesson, $request->query('t'))) {
            return $this->fail('Код устарел', 'QR-код меняется каждые несколько секунд. Отсканируйте его с экрана ещё раз.');
        }
        $request->session()->put("scan_pass.{$lesson->id}", now()->addMinutes(config('attendance.scan_pass_minutes'))->timestamp);

        return redirect()->route('scan.confirm', $lesson);
    }

    /** Шаг 2 (после входа): ставим отметку. */
    public function confirm(Request $request, Lesson $lesson)
    {
        $user = $request->user();
        if ($user->isTeacher()) {
            return $this->fail('Это аккаунт преподавателя', 'Отмечаться могут только студенты.');
        }

        if ($user->group_id !== $lesson->group_id) {
            return $this->fail('Вас нет в списке этой группы',
                'Эта пара для группы '.$lesson->group->name.'. Если это ошибка, подойдите к преподавателю.');
        }

        $already = Attendance::where('lesson_id', $lesson->id)->where('user_id', $user->id)->first();
        if ($already) {
            return redirect()->route('student.lessons.show', $lesson)
                ->with('status', 'Вы уже отмечены на этой паре в '.$already->created_at->format('H:i').'. Повторно отметиться нельзя.');
        }

        $pass = $request->session()->pull("scan_pass.{$lesson->id}");
        if (! $pass || $pass < now()->timestamp) {
            return $this->fail('Отсканируйте QR-код', 'Чтобы отметиться, отсканируйте QR-код с экрана в аудитории.');
        }
        if (! $lesson->isOpen()) {
            return $this->fail('Отметка закрыта', 'Преподаватель уже закрыл отметку.');
        }

        // Устройство запоминаем в cookie: с одного телефона на паре отмечается только один студент.
        $device = $request->cookie('device_id');
        if (! $device || ! preg_match('/^[A-Za-z0-9]{40}$/', $device)) {
            $device = Str::random(40);
        }
        Cookie::queue('device_id', $device, 60 * 24 * 365);

        $other = Attendance::where('lesson_id', $lesson->id)->where('device_id', $device)->with('user')->first();
        if ($other) {
            return $this->fail('С этого устройства уже отметились',
                "На этой паре с этого устройства отмечен(а) {$other->user->name}. Каждый студент отмечается со своего телефона.");
        }

        try {
            Attendance::create([
                'lesson_id' => $lesson->id,
                'user_id' => $user->id,
                'device_id' => $device,
                'ip' => $request->ip(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // одновременные двойные нажатия
        }

        return redirect()->route('student.lessons.show', $lesson)->with('status', 'Посещение отмечено!');
    }

    private function fail(string $title, string $text)
    {
        return response()->view('message', ['ok' => false, 'title' => $title, 'text' => $text], 403);
    }
}
