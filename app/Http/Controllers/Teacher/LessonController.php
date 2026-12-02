<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Submission;
use App\Support\QrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $teacher = $request->user();
        $lessons = $teacher->lessons()->withCount(['attendances', 'submissions'])->latest()->get();

        return view('teacher.index', [
            'lessons' => $lessons,
            'screenUrl' => route('screen.show', $teacher->screenKey()),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'group_name' => ['nullable', 'string', 'max:50'],
            'assignment_text' => ['nullable', 'string', 'max:20000'],
            'assignment_file' => ['nullable', 'file', 'max:'.config('attendance.max_upload_kb')],
        ]);

        $lesson = new Lesson($data);
        $lesson->teacher_id = $request->user()->id;
        if ($file = $request->file('assignment_file')) {
            $lesson->assignment_file = $file->store('assignments');
            $lesson->assignment_file_name = $file->getClientOriginalName();
        }
        $lesson->save();

        return redirect()->route('teacher.lessons.show', $lesson);
    }

    public function show(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        $lesson->load(['submissions.user']);

        return view('teacher.show', [
            'lesson' => $lesson,
            'screenUrl' => route('screen.show', $request->user()->screenKey()),
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        $data = $request->validate([
            'assignment_text' => ['nullable', 'string', 'max:20000'],
            'assignment_file' => ['nullable', 'file', 'max:'.config('attendance.max_upload_kb')],
        ]);
        $lesson->assignment_text = $data['assignment_text'] ?? null;
        if ($file = $request->file('assignment_file')) {
            if ($lesson->assignment_file) {
                Storage::delete($lesson->assignment_file);
            }
            $lesson->assignment_file = $file->store('assignments');
            $lesson->assignment_file_name = $file->getClientOriginalName();
        }
        $lesson->save();

        return back()->with('status', 'Задание сохранено.');
    }

    /** Кнопка «Начать отметку»: показываем QR. Другие открытые пары преподавателя закрываются. */
    public function open(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        $request->user()->lessons()->whereNotNull('opened_at')->whereNull('closed_at')
            ->whereKeyNot($lesson->id)->update(['closed_at' => now()]);
        $lesson->update(['opened_at' => now(), 'closed_at' => null]);

        return back();
    }

    public function close(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        if ($lesson->isOpen()) {
            $lesson->update(['closed_at' => now()]);
        }

        return back();
    }

    /** Данные для страницы пары: QR и список отметившихся, обновляются каждую секунду. */
    public function live(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        $attendances = $lesson->attendances()->with('user')->oldest()->get();

        return response()->json(QrToken::liveState($lesson) + [
            'attendances' => $attendances->map(fn ($a) => [
                'name' => $a->user->name,
                'group' => $a->user->group_name,
                'email' => $a->user->email,
                'time' => $a->created_at->format('H:i:s'),
            ]),
            'submissions' => $lesson->submissions()->count(),
        ])->header('Cache-Control', 'no-store');
    }

    public function csv(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        $rows = $lesson->attendances()->with('user')->oldest()->get();
        $subs = $lesson->submissions()->get()->keyBy('user_id');

        return response()->streamDownload(function () use ($rows, $subs) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['№', 'ФИО', 'Группа', 'Почта', 'Время отметки', 'Работа сдана', 'Оценка'], ';');
            foreach ($rows as $i => $a) {
                $s = $subs->get($a->user_id);
                fputcsv($out, [$i + 1, $a->user->name, $a->user->group_name, $a->user->email,
                    $a->created_at->format('d.m.Y H:i:s'), $s ? 'да' : 'нет', $s?->grade], ';');
            }
            fclose($out);
        }, "poseshaemost-{$lesson->id}.csv", ['Content-Type' => 'text/csv; charset=utf-8']);
    }

    public function assignmentFile(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        abort_unless($lesson->assignment_file, 404);

        return Storage::download($lesson->assignment_file, $lesson->assignment_file_name);
    }

    public function submissionFile(Request $request, Submission $submission)
    {
        $this->authorizeLesson($request, $submission->lesson);
        abort_unless($submission->file_path, 404);

        return Storage::download($submission->file_path, $submission->file_name);
    }

    public function grade(Request $request, Submission $submission)
    {
        $this->authorizeLesson($request, $submission->lesson);
        $data = $request->validate([
            'grade' => ['nullable', 'string', 'max:20'],
            'teacher_comment' => ['nullable', 'string', 'max:5000'],
        ]);
        $submission->update($data + ['checked_at' => now()]);

        return back()->with('status', 'Оценка сохранена: '.$submission->user->name);
    }

    private function authorizeLesson(Request $request, Lesson $lesson): void
    {
        abort_unless($lesson->teacher_id === $request->user()->id, 403);
    }
}
