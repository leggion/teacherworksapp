@extends('layouts.app')
@section('title', 'Смена пароля')
@section('content')
<form class="card" method="post" action="{{ route('password.change') }}" style="max-width:420px;margin:40px auto">
  @csrf
  <h1>Смена пароля</h1>
  <label>Текущий пароль<input type="password" name="current_password" required></label>
  <label>Новый пароль<input type="password" name="password" required minlength="6"></label>
  <label>Новый пароль ещё раз<input type="password" name="password_confirmation" required></label>
  <button style="width:100%">Сохранить</button>
</form>
@endsection
