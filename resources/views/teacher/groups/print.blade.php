<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Логины группы {{ $group->name }}</title>
<style>
body{font:14px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;margin:16px;color:#111;background:#fff}
.cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:8px}
.c{border:1px dashed #999;padding:10px 12px;break-inside:avoid}.c b{font-size:15px}.c code{font-size:16px;font-weight:700}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}@media print{.noprint{display:none}}
</style></head><body>
<div class="top"><h2 style="margin:0">Группа {{ $group->name }}</h2><button class="noprint" onclick="print()">Печать</button></div>
<div class="cards">
@foreach ($students as $s)
  <div class="c"><b>{{ $s->name }}</b><br>Группа {{ $group->name }}<br>
    Логин: <code>{{ $s->login }}</code><br>
    Пароль: @if($s->initial_password)<code>{{ $s->initial_password }}</code>@else <i>уже изменён студентом</i>@endif<br>
    <small>Отметка: отсканируйте QR на паре. Сайт: {{ $url }}</small></div>
@endforeach
</div>
</body></html>
