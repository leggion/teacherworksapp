@extends('layouts.app')
@section('title', 'Группы и студенты')
@section('content')
<h1>Группы и студенты</h1>
<div class="grid">
  <div class="card">
    <h2>Группы</h2>
    @if ($groups->isEmpty())
      <p class="mute">Пока нет групп.</p>
    @else
    <table>
      <tr><th>Группа</th><th>Студентов</th></tr>
      @foreach ($groups as $g)
        <tr><td><a href="{{ route('teacher.groups.show', $g) }}">{{ $g->name }}</a></td><td>{{ $g->students_count }}</td></tr>
      @endforeach
    </table>
    @endif
  </div>
  <form class="card" method="post" action="{{ route('teacher.groups.store') }}">
    @csrf
    <h2>Новая группа</h2>
    <label>Название<input name="name" value="{{ old('name') }}" required placeholder="ИС-21"></label>
    <button>Создать</button>
    <p class="small mute">Отмечаться на паре могут только студенты из списка группы.</p>
  </form>
</div>
@endsection
