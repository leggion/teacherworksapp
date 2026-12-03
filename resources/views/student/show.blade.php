@extends('layouts.app')
@section('title', $lesson->title)
@section('content')
<p class="small"><a href="{{ route('student.lessons.index') }}">← Мои пары</a></p>
<h1>{{ $lesson->title }} <span class="mute">{{ $lesson->group->name }}</span></h1>
<p class="small"><span class="pill on">✓ Отмечен(а) {{ $attendance->created_at->format('d.m.Y в H:i') }}</span> <span class="mute">Преподаватель: {{ $lesson->teacher->name }}</span></p>

<div class="card">
  <h2>Задание</h2>
  @if ($lesson->assignment_text || $lesson->assignment_file)
    @if ($lesson->assignment_text)<pre class="task">{{ $lesson->assignment_text }}</pre>@endif
    @if ($lesson->assignment_file)<p><a class="btn sec" href="{{ route('student.lessons.assignment', $lesson) }}">Скачать файл: {{ $lesson->assignment_file_name }}</a></p>@endif
  @else
    <p class="mute">Преподаватель пока не добавил задание. Обновите страницу позже.</p>
  @endif
</div>

<div class="card">
  <h2>Моя работа</h2>
  @if ($submission?->checked_at)
    <p><b>Проверено.</b> @if($submission->grade)Оценка: <b>{{ $submission->grade }}</b>.@endif</p>
    @if ($submission->teacher_comment)<p>Комментарий преподавателя: {{ $submission->teacher_comment }}</p>@endif
    @if ($submission->answer)<pre class="task mute">{{ $submission->answer }}</pre>@endif
    @if ($submission->file_path)<p class="small">Файл: <a href="{{ route('student.lessons.myfile', $lesson) }}">{{ $submission->file_name }}</a></p>@endif
  @else
    @if ($submission)<p class="small mute">Отправлено {{ $submission->updated_at->format('d.m H:i') }}. Можно исправить, пока преподаватель не проверил.</p>@endif
    <form method="post" action="{{ route('student.lessons.submit', $lesson) }}" enctype="multipart/form-data">
      @csrf
      <label>Ответ<textarea name="answer" placeholder="Текст ответа или ссылка">{{ old('answer', $submission?->answer) }}</textarea></label>
      @if ($submission?->file_path)<p class="small">Прикреплён файл: <a href="{{ route('student.lessons.myfile', $lesson) }}">{{ $submission->file_name }}</a></p>@endif
      <label>{{ $submission?->file_path ? 'Заменить файл' : 'Файл с работой' }}<input type="file" name="file"></label>
      <button>{{ $submission ? 'Отправить заново' : 'Отправить на проверку' }}</button>
    </form>
  @endif
</div>
@endsection
