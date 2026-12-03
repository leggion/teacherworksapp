@extends('layouts.app')
@section('title', 'Мои пары')
@section('content')
<h1>Мои пары</h1>
<div class="grid">
<form class="card" method="post" action="{{ route('teacher.lessons.store') }}" enctype="multipart/form-data">
  @csrf
  <h2>Новая пара</h2>
  @if ($groups->isEmpty())<p class="err">Сначала добавьте группу и список студентов: <a href="{{ route('teacher.groups.index') }}">Группы и студенты</a>.</p>@endif
  <div class="row">
    <div style="flex:2;min-width:180px"><label>Предмет / тема<input name="title" value="{{ old('title') }}" required placeholder="Базы данных, лаб. №3"></label></div>
    <div style="flex:1;min-width:120px"><label>Группа<select name="group_id" required>
      <option value="">Выберите</option>
      @foreach ($groups as $g)<option value="{{ $g->id }}" @selected(old('group_id') == $g->id)>{{ $g->name }} ({{ $g->students_count }})</option>@endforeach
    </select></label></div>
  </div>
  <label>Задание (студенты увидят его после отметки)<textarea name="assignment_text">{{ old('assignment_text') }}</textarea></label>
  <label>Файл задания (необязательно)<input type="file" name="assignment_file"></label>
  <button>Создать пару</button>
</form>
<div class="card">
  <h2>Экран аудитории</h2>
  <p class="small">Откройте эту ссылку на проекторе или на компьютерах студентов. Когда вы нажмёте «Начать отметку», там сам появится QR-код.</p>
  <p><input readonly value="{{ $screenUrl }}" onclick="this.select()"></p>
  <a class="btn sec" href="{{ $screenUrl }}" target="_blank">Открыть экран</a>
</div>
</div>
<div class="card">
  <h2>Все пары</h2>
  @if ($lessons->isEmpty())
    <p class="mute">Пока нет пар.</p>
  @else
  <table>
    <tr><th>Пара</th><th>Группа</th><th>Создана</th><th>Отметились</th><th>Работ</th><th>Статус</th></tr>
    @foreach ($lessons as $l)
    <tr>
      <td><a href="{{ route('teacher.lessons.show', $l) }}">{{ $l->title }}</a></td>
      <td>{{ $l->group->name }}</td>
      <td>{{ $l->created_at->format('d.m.Y H:i') }}</td>
      <td>{{ $l->attendances_count }}</td>
      <td>{{ $l->submissions_count }}</td>
      <td><span class="pill {{ $l->isOpen() ? 'on' : '' }}">{{ $l->status() }}</span></td>
    </tr>
    @endforeach
  </table>
  @endif
</div>
@endsection
