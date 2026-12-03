@extends('layouts.app')
@section('title', $lesson->title)
@section('content')
<p class="small"><a href="{{ route('teacher.lessons.index') }}">← Все пары</a></p>
<div class="row" style="justify-content:space-between">
  <h1>{{ $lesson->title }} <span class="mute">{{ $lesson->group->name }}</span></h1>
  <span class="pill {{ $lesson->isOpen() ? 'on' : '' }}">{{ $lesson->status() }}</span>
</div>

<div class="grid">
  <div class="card">
    @if ($lesson->isOpen())
      <div class="qr" id="qr"></div>
      <div class="bar" style="margin-top:8px"><i id="bar"></i></div>
      <p class="small mute">Код меняется каждые {{ \App\Support\QrToken::period() }} с, поэтому фото QR в чате быстро перестаёт работать. Этот же QR сейчас показан на <a href="{{ $screenUrl }}" target="_blank">экране аудитории</a>.</p>
      <div class="row">
        <button class="sec" onclick="document.getElementById('qr').requestFullscreen()">На весь экран</button>
        <form method="post" action="{{ route('teacher.lessons.close', $lesson) }}" onsubmit="return confirm('Закрыть отметку?')">@csrf<button class="danger">Закрыть отметку</button></form>
      </div>
    @else
      <h2>{{ $lesson->closed_at ? 'Отметка закрыта в '.$lesson->closed_at->format('H:i') : 'Отметка ещё не начата' }}</h2>
      <p class="small mute">После нажатия QR-код появится здесь и на <a href="{{ $screenUrl }}" target="_blank">экране аудитории</a>.</p>
      <form method="post" action="{{ route('teacher.lessons.open', $lesson) }}">@csrf
        <button style="font-size:18px;padding:14px 24px">{{ $lesson->closed_at ? 'Возобновить отметку' : 'Начать отметку' }}</button></form>
    @endif
  </div>

  <div class="card">
    <div class="row" style="justify-content:space-between">
      <div><div class="mute small">Присутствуют</div><div class="big"><span id="count">{{ $lesson->attendances()->count() }}</span> <span class="mute" style="font-size:24px">из <span id="total">{{ $lesson->group->students()->count() }}</span></span></div></div>
      <a class="btn sec" href="{{ route('teacher.lessons.csv', $lesson) }}">Скачать CSV</a>
    </div>
    <table id="list" class="small" style="margin-top:12px"></table>
  </div>
</div>

<form class="card" method="post" action="{{ route('teacher.lessons.update', $lesson) }}" enctype="multipart/form-data">
  @csrf
  <h2>Задание к паре</h2>
  <textarea name="assignment_text" placeholder="Текст задания">{{ old('assignment_text', $lesson->assignment_text) }}</textarea>
  @if ($lesson->assignment_file)
    <p class="small">Файл: <a href="{{ route('teacher.lessons.assignment', $lesson) }}">{{ $lesson->assignment_file_name }}</a></p>
  @endif
  <label>{{ $lesson->assignment_file ? 'Заменить файл' : 'Файл задания' }}<input type="file" name="assignment_file"></label>
  <button>Сохранить задание</button>
</form>

<div class="card">
  <h2>Сданные работы ({{ $lesson->submissions->count() }})</h2>
  @forelse ($lesson->submissions->sortBy('created_at') as $s)
    <div style="border-top:1px solid var(--line);padding:12px 0">
      <div class="row" style="justify-content:space-between">
        <b>{{ $s->user->name }}</b>
        <span class="small mute">сдано {{ $s->updated_at->format('d.m H:i') }}@if($s->checked_at), проверено@endif</span>
      </div>
      @if ($s->answer)<pre class="task" style="margin:8px 0">{{ $s->answer }}</pre>@endif
      @if ($s->file_path)<p class="small">Файл: <a href="{{ route('teacher.submissions.file', $s) }}">{{ $s->file_name }}</a></p>@endif
      <form method="post" action="{{ route('teacher.submissions.grade', $s) }}" class="row">
        @csrf
        <input name="grade" value="{{ $s->grade }}" placeholder="Оценка" style="width:110px;margin:0">
        <input name="teacher_comment" value="{{ $s->teacher_comment }}" placeholder="Комментарий" style="flex:1;min-width:160px;margin:0">
        <button class="sec">{{ $s->checked_at ? 'Обновить' : 'Проверено' }}</button>
      </form>
    </div>
  @empty
    <p class="mute">Пока никто не сдал работу. Новые работы появятся после обновления страницы.</p>
  @endforelse
</div>
@endsection

@push('scripts')
<script>
const liveUrl = @json(route('teacher.lessons.live', $lesson));
const wasOpen = @json($lesson->isOpen());
let shown = null;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function tick() {
  try {
    const d = await (await fetch(liveUrl, {headers: {Accept: 'application/json'}})).json();
    if (d.open !== wasOpen) return location.reload();
    const qr = document.getElementById('qr');
    if (qr && d.qr && shown !== d.window) { qr.innerHTML = d.qr; shown = d.window; }
    const bar = document.getElementById('bar'); if (bar) bar.style.width = (100 * d.left / d.period) + '%';
    document.getElementById('count').textContent = d.present;
    document.getElementById('total').textContent = d.total;
    document.getElementById('list').innerHTML = '<tr><th>#</th><th>Студент</th><th>Отметка</th></tr>' +
      d.roster.map((r, i) => `<tr class="${r.time ? '' : 'absent'}"><td>${i + 1}</td><td>${esc(r.name)}</td><td>${r.time ? '<span class="ok">✓ ' + esc(r.time) + '</span>' : 'нет'}</td></tr>`).join('');
  } catch (e) {}
}
tick(); setInterval(tick, 1000);
</script>
@endpush
