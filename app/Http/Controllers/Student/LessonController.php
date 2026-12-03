<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $attendances = $request->user()->attendances()->with('lesson.teacher')->latest()->get();
        $submissions = Submission::where('user_id', $request->user()->id)->get()->keyBy('lesson_id');

        return view('student.index', compact('attendances', 'submissions'));
    }

    public function show(Request $request, Lesson $lesson)
    {
        $attendance = $this->attendanceOrFail($request, $lesson);
        $submission = $lesson->submissions()->where('user_id', $request->user()->id)->first();

        return view('student.show', compact('lesson', 'attendance', 'submission'));
    }

    public function submit(Request $request, Lesson $lesson)
    {
        $this->attendanceOrFail($request, $lesson);
        $data = $request->validate([
            'answer' => ['nullable', 'string', 'max:20000', 'required_without:file'],
            'file' => ['nullable', 'file', 'max:'.config('attendance.max_upload_kb')],
        ], ['answer.required_without' => 'Напишите ответ или прикрепите файл.']);

        $submission = Submission::firstOrNew(['lesson_id' => $lesson->id, 'user_id' => $request->user()->id]);
        if ($submission->checked_at) {
            return back()->withErrors(['answer' => 'Работа уже проверена, изменить её нельзя.']);
        }
        $submission->answer = $data['answer'] ?? $submission->answer;
        if ($file = $request->file('file')) {
            if ($submission->file_path) {
                Storage::delete($submission->file_path);
            }
            $submission->file_path = $file->store('submissions/'.$lesson->id);
            $submission->file_name = $file->getClientOriginalName();
        }
        $submission->save();

        return back()->with('status', 'Работа отправлена преподавателю на проверку.');
    }

    public function assignmentFile(Request $request, Lesson $lesson)
    {
        $this->attendanceOrFail($request, $lesson);
        abort_unless($lesson->assignment_file, 404);

        return Storage::download($lesson->assignment_file, $lesson->assignment_file_name);
    }

    public function myFile(Request $request, Lesson $lesson)
    {
        $submission = $lesson->submissions()->where('user_id', $request->user()->id)->firstOrFail();
        abort_unless($submission->file_path, 404);

        return Storage::download($submission->file_path, $submission->file_name);
    }

    /** Задание видят только студенты, которые отметились на паре. */
    private function attendanceOrFail(Request $request, Lesson $lesson)
    {
        $attendance = $lesson->attendances()->where('user_id', $request->user()->id)->first();
        abort_unless($attendance, 403, 'Задание доступно только тем, кто отметился на паре.');

        return $attendance;
    }
}
