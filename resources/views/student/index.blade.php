@extends('layouts.app')
@section('title', 'Мои пары')
@section('content')
<h1>Мои пары</h1>
<div class="card">
  <p class="small mute" style="margin-top:0">Чтобы отметиться на паре, отсканируйте QR-код с экрана в аудитории камерой телефона.</p>
  @if ($attendances->isEmpty())
    <p class="mute">Вы ещё ни разу не отметились.</p>
  @else
  <table>
    <tr><th>Пара</th><th>Преподаватель</th><th>Отметка</th><th>Работа</th></tr>
    @foreach ($attendances as $a)
      @php($s = $submissions->get($a->lesson_id))
      <tr>
        <td><a href="{{ route('student.lessons.show', $a->lesson) }}">{{ $a->lesson->title }}</a></td>
        <td>{{ $a->lesson->teacher->name }}</td>
        <td>{{ $a->created_at->format('d.m.Y H:i') }}</td>
        <td>@if(!$s)<span class="mute">не сдана</span>@elseif($s->checked_at)проверена@if($s->grade): <b>{{ $s->grade }}</b>@endif @else на проверке @endif</td>
      </tr>
    @endforeach
  </table>
  @endif
</div>
@endsection
