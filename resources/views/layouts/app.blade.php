<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Посещаемость')</title>
<style>
:root{--bg:#f6f7f9;--card:#fff;--ink:#1d2330;--mute:#6b7280;--line:#e5e7eb;--acc:#2563eb;--acc2:#eef2ff;--ok:#16a34a;--bad:#dc2626}
*{box-sizing:border-box}body{margin:0;font:16px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink)}
header{background:var(--card);border-bottom:1px solid var(--line)}header .in{max-width:1080px;margin:0 auto;padding:12px 16px;display:flex;gap:16px;align-items:center;justify-content:space-between}
header b{font-size:17px}header a{color:var(--ink);text-decoration:none}
main{max-width:1080px;margin:0 auto;padding:24px 16px}
h1{font-size:24px;margin:0 0 16px}h2{font-size:18px;margin:0 0 12px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:16px;margin-bottom:16px}
label{display:block;font-size:14px;color:var(--mute)}
input,textarea,select{font:inherit;width:100%;padding:10px 12px;border-radius:8px;border:1px solid var(--line);margin:4px 0 12px;background:#fff;color:var(--ink)}
textarea{min-height:110px;resize:vertical}
button,.btn{font:inherit;background:var(--acc);color:#fff;border:0;cursor:pointer;text-decoration:none;display:inline-block;padding:10px 16px;border-radius:8px}
.btn.sec,button.sec{background:var(--acc2);color:var(--acc)}button.danger{background:var(--bad)}button.link{background:none;color:var(--mute);padding:0}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:8px;border-bottom:1px solid var(--line);vertical-align:top}th{color:var(--mute);font-weight:500;font-size:14px}
.mute{color:var(--mute)}.small{font-size:14px}.row{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px}@media(max-width:800px){.grid{grid-template-columns:1fr}}
.big{font-size:44px;font-weight:700;line-height:1.1}.ok{color:var(--ok)}.bad{color:var(--bad)}
.flash{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.pill{display:inline-block;padding:2px 10px;border-radius:999px;font-size:13px;background:var(--acc2);color:var(--acc)}.pill.on{background:#dcfce7;color:#166534}
.qr svg{width:100%;height:auto;display:block;background:#fff;border-radius:12px}
.bar{height:6px;background:var(--line);border-radius:3px;overflow:hidden}.bar>i{display:block;height:100%;background:var(--acc);transition:width .9s linear}
pre.task{white-space:pre-wrap;font:inherit;margin:0}
tr.absent td{color:var(--mute)}code{background:var(--acc2);padding:1px 6px;border-radius:4px}
@media print{header,.noprint{display:none!important}body{background:#fff}main{padding:0}}
</style>
</head>
<body>
@auth
<header><div class="in">
  <div class="row"><a href="{{ route('home') }}"><b>Посещаемость</b></a>
    @if (auth()->user()->isTeacher())<a class="small" href="{{ route('teacher.lessons.index') }}">Пары</a><a class="small" href="{{ route('teacher.groups.index') }}">Группы и студенты</a><a class="small" href="{{ route('teacher.teachers.index') }}">Преподаватели</a>@endif</div>
  <div class="row small"><span class="mute">{{ auth()->user()->name }}@if(auth()->user()->group), {{ auth()->user()->group->name }}@endif</span>
    <a class="mute" href="{{ route('password.edit') }}">Пароль</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Выйти</button></form></div>
</div></header>
@endauth
<main>
  @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
  @if ($errors->any())<div class="err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
