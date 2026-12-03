@extends('layouts.app')
@section('title', 'Первый запуск')
@section('content')
<form class="card" method="post" action="{{ route('setup') }}" style="max-width:460px;margin:40px auto">
  @csrf
  <h1>Первый запуск</h1>
  <p class="small mute">Создайте аккаунт преподавателя. Потом в разделе «Преподаватели» можно добавить коллег.</p>
  <label>ФИО<input name="name" value="{{ old('name') }}" required autofocus></label>
  <label>Логин (латиницей)<input name="login" value="{{ old('login') }}" required autocapitalize="none" placeholder="ivanova"></label>
  <label>Пароль<input type="password" name="password" required minlength="6"></label>
  <label>Пароль ещё раз<input type="password" name="password_confirmation" required></label>
  <button style="width:100%">Создать и войти</button>
</form>
@endsection
