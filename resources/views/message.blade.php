@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="card" style="max-width:480px;margin:40px auto;text-align:center">
  <div class="big {{ $ok ? 'ok' : 'bad' }}">{{ $ok ? '✓' : '✕' }}</div>
  <h1>{{ $title }}</h1>
  <p>{{ $text }}</p>
</div>
@endsection
