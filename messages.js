// MySQL деректер қорындағы хабарламаларды PHP (messages_api.php) арқылы алып, бетке шығару
const API = 'messages_api.php';
const info = document.getElementById('info');
const list = document.getElementById('list');

function safe(text) {
  const div = document.createElement('div');
  div.textContent = text == null ? '' : String(text);
  return div.innerHTML;
}

fetch(API, { cache: 'no-store' })
  .then(r => r.json())
  .then(d => {
    if (!d.ok) throw new Error(d.error || 'Қате');
    if (d.messages.length === 0) {
      info.textContent = 'Әзірге хабарлама жоқ.';
      return;
    }
    info.textContent = 'Деректер қорында: ' + d.count + ' хабарлама';
    d.messages.forEach(m => {
      list.innerHTML +=
        '<div class="msg"><div class="head"><b>' + safe(m.name) + '</b><span>' +
        safe(m.email) + ' · ' + safe(m.created_at) + '</span></div><p>' + safe(m.message) + '</p></div>';
    });
  })
  .catch(err => {
    info.textContent = (err instanceof SyntaxError || err.message === 'Failed to fetch')
      ? 'Сервер табылмады. Бұл бет XAMPP (Apache + MySQL) арқылы жұмыс істейді: http://localhost/Yasmin.lab.rez-2/messages.html'
      : err.message;
  });
