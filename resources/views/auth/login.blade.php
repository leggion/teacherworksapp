@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<form class="card" method="post" action="{{ route('login') }}" style="max-width:420px;margin:40px auto">
  @csrf
  <h1>Вход</h1>
  @if (session('url.intended') && str_contains(session('url.intended'), '/scan/'))
    <p class="flash">QR-код принят. Войдите, чтобы отметиться.</p>
  @endif
  <label>Логин<input name="login" value="{{ old('login') }}" required autofocus autocapitalize="none" autocorrect="off" autocomplete="username"></label>
  <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
  <button style="width:100%">Войти</button>
  <p class="small mute" style="text-align:center">Логин и пароль выдаёт преподаватель или куратор группы.</p>
</form>
@endsection
