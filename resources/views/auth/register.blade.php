@extends('layouts.app')
@section('title', 'Регистрация студента')
@section('content')
<form class="card" method="post" action="{{ route('register') }}" style="max-width:420px;margin:40px auto">
  @csrf
  <h1>Регистрация студента</h1>
  <label>ФИО<input name="name" value="{{ old('name') }}" required autofocus></label>
  <label>Группа<input name="group_name" value="{{ old('group_name') }}" required placeholder="ИС-21"></label>
  <label>Почта<input type="email" name="email" value="{{ old('email') }}" required></label>
  <label>Пароль<input type="password" name="password" required minlength="6"></label>
  <label>Пароль ещё раз<input type="password" name="password_confirmation" required></label>
  <button style="width:100%">Зарегистрироваться</button>
  <p class="small mute" style="text-align:center"><a href="{{ route('login') }}">Уже есть аккаунт</a></p>
</form>
@endsection
