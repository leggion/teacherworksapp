<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Экран аудитории</title>
<style>
:root{--bg:#0f172a;--ink:#f8fafc;--mute:#94a3b8;--acc:#60a5fa}
*{box-sizing:border-box}html,body{height:100%}body{margin:0;background:var(--bg);color:var(--ink);font:18px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;display:flex;align-items:center;justify-content:center;text-align:center}
#qr svg{width:min(78vh,90vw);height:auto;display:block;margin:0 auto;border-radius:16px;background:#fff}
h1{margin:0 0 4px;font-size:clamp(22px,4vw,40px)}.mute{color:var(--mute)}
.bar{height:6px;background:#1e293b;border-radius:3px;overflow:hidden;width:min(78vh,90vw);margin:12px auto}.bar>i{display:block;height:100%;background:var(--acc);transition:width .9s linear}
</style>
</head>
<body>
<div id="wait"><h1>Ожидание</h1><p class="mute">QR-код появится, когда преподаватель ({{ $teacher->name }}) начнёт отметку.</p></div>
<div id="open" hidden>
  <h1 id="title"></h1>
  <p class="mute">Отсканируйте камерой телефона, чтобы отметиться. Отметились: <b id="count">0</b></p>
  <div id="qr"></div>
  <div class="bar"><i id="bar"></i></div>
</div>
<script>
const liveUrl = @json(route('screen.live', $key));
let shown = null;
async function tick() {
  try {
    const d = await (await fetch(liveUrl, {headers: {Accept: 'application/json'}})).json();
    document.getElementById('wait').hidden = d.open;
    document.getElementById('open').hidden = !d.open;
    if (!d.open) { shown = null; return; }
    document.getElementById('title').textContent = d.title + (d.group ? ' · ' + d.group : '');
    document.getElementById('count').textContent = d.count;
    if (shown !== d.window) { document.getElementById('qr').innerHTML = d.qr; shown = d.window; }
    document.getElementById('bar').style.width = (100 * d.left / d.period) + '%';
  } catch (e) {}
}
tick(); setInterval(tick, 1000);
</script>
</body>
</html>
