@extends('layouts.app')
@section('title', 'Группа '.$group->name)
@section('content')
<p class="small"><a href="{{ route('teacher.groups.index') }}">← Все группы</a></p>
<div class="row" style="justify-content:space-between">
  <h1>Группа {{ $group->name }} <span class="mute">{{ $students->count() }} студ.</span></h1>
  @if ($students->isNotEmpty())<a class="btn sec" href="{{ route('teacher.groups.print', $group) }}" target="_blank">Распечатать логины и пароли</a>@endif
</div>

<div class="grid">
  <div class="card">
    <h2>Список студентов</h2>
    @if ($students->isEmpty())
      <p class="mute">Список пуст. Добавьте студентов справа.</p>
    @else
    <table class="small">
      <tr><th>#</th><th>ФИО</th><th>Логин</th><th>Пароль</th><th></th></tr>
      @foreach ($students as $i => $s)
      <tr>
        <td>{{ $i + 1 }}</td><td>{{ $s->name }}</td><td><code>{{ $s->login }}</code></td>
        <td>@if($s->initial_password)<code>{{ $s->initial_password }}</code>@else<span class="mute">свой</span>@endif</td>
        <td class="row" style="gap:8px;flex-wrap:nowrap">
          <form method="post" action="{{ route('teacher.groups.students.reset', [$group, $s]) }}" onsubmit="return confirm('Выдать новый пароль?')">@csrf<button class="link" title="Сбросить пароль">сброс</button></form>
          <form method="post" action="{{ route('teacher.groups.students.remove', [$group, $s]) }}" onsubmit="return confirm('Удалить {{ $s->name }} из списка? Его отметки тоже удалятся.')">@csrf @method('DELETE')<button class="link bad" title="Удалить">✕</button></form>
        </td>
      </tr>
      @endforeach
    </table>
    <p class="small mute">«свой» значит, что студент уже сменил выданный пароль. Если он его забыл, нажмите «сброс».</p>
    @endif
  </div>
  <form class="card" method="post" action="{{ route('teacher.groups.students.add', $group) }}">
    @csrf
    <h2>Добавить студентов</h2>
    <label>ФИО, по одному в строке. Можно скопировать столбец из Excel.
      <textarea name="names" rows="10" placeholder="Ахметов Данияр&#10;Иванова Мария&#10;Сериккызы Айгерим">{{ old('names') }}</textarea></label>
    <button>Добавить в список</button>
    <p class="small mute">Каждому студенту автоматически создаётся логин (фамилия латиницей) и пароль из 6 цифр.</p>
  </form>
</div>
@endsection
