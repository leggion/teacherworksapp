@extends('layouts.app')
@section('title', 'Преподаватели')
@section('content')
<h1>Преподаватели</h1>
<div class="grid">
  <div class="card">
    <table>
      <tr><th>ФИО</th><th>Логин</th></tr>
      @foreach ($teachers as $t)<tr><td>{{ $t->name }}</td><td><code>{{ $t->login }}</code></td></tr>@endforeach
    </table>
  </div>
  <form class="card" method="post" action="{{ route('teacher.teachers.store') }}">
    @csrf
    <h2>Добавить преподавателя</h2>
    <label>ФИО<input name="name" value="{{ old('name') }}" required></label>
    <label>Логин (латиницей)<input name="login" value="{{ old('login') }}" required autocapitalize="none"></label>
    <label>Пароль<input name="password" required minlength="6"></label>
    <button>Добавить</button>
  </form>
</div>
@endsection
