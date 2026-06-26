// ---------- Theme toggle (light/dark) ----------
(function () {
  const saved = localStorage.getItem('theme');
  if (saved) document.documentElement.setAttribute('data-theme', saved);
  window.toggleTheme = function () {
    const cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', cur);
    localStorage.setItem('theme', cur);
  };
})();

// ---------- Mobile nav ----------
document.addEventListener('click', function (e) {
  if (e.target.closest('.nav-toggle')) {
    document.querySelector('.nav-links')?.classList.toggle('open');
  }
});

// ---------- Back to top ----------
(function () {
  const btn = document.createElement('button');
  btn.className = 'to-top'; btn.innerHTML = '↑'; btn.title = 'Back to top';
  btn.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
  document.body.appendChild(btn);
  window.addEventListener('scroll', () => btn.classList.toggle('show', window.scrollY > 400));
})();

// ---------- Toast ----------
function toast(msg, type = 'info') {
  let stack = document.querySelector('.toast-stack');
  if (!stack) { stack = document.createElement('div'); stack.className = 'toast-stack'; document.body.appendChild(stack); }
  const t = document.createElement('div');
  t.className = 'toast ' + type; t.textContent = msg; stack.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}
window.toast = toast;

// ---------- Confirm dialog (lightweight SweetAlert-style) ----------
window.confirmDialog = function (msg) {
  return new Promise((resolve) => {
    const wrap = document.createElement('div');
    wrap.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.5);display:flex;align-items:center;justify-content:center;z-index:300';
    wrap.innerHTML = `<div style="background:var(--surface);padding:24px;border-radius:14px;max-width:380px;text-align:center;box-shadow:var(--shadow)">
      <p style="margin:0 0 18px;font-weight:500">${msg}</p>
      <div style="display:flex;gap:8px;justify-content:center">
        <button class="btn btn-ghost" data-no>Cancel</button>
        <button class="btn btn-primary" data-yes>Confirm</button>
      </div></div>`;
    wrap.addEventListener('click', (e) => {
      if (e.target.dataset.yes !== undefined) { wrap.remove(); resolve(true); }
      else if (e.target.dataset.no !== undefined || e.target === wrap) { wrap.remove(); resolve(false); }
    });
    document.body.appendChild(wrap);
  });
};

// ---------- Carousel ----------
(function () {
  const c = document.querySelector('.carousel');
  if (!c) return;
  const track = c.querySelector('.carousel-track');
  const slides = c.querySelectorAll('.carousel-slide');
  const dotsWrap = c.querySelector('.carousel-dots');
  let i = 0;
  slides.forEach((_, idx) => {
    const b = document.createElement('button');
    if (idx === 0) b.classList.add('active');
    b.onclick = () => go(idx);
    dotsWrap.appendChild(b);
  });
  function go(n) {
    i = (n + slides.length) % slides.length;
    track.style.transform = `translateX(-${i * 100}%)`;
    dotsWrap.querySelectorAll('button').forEach((b, idx) => b.classList.toggle('active', idx === i));
  }
  c.querySelector('.prev').onclick = () => go(i - 1);
  c.querySelector('.next').onclick = () => go(i + 1);
  let timer = setInterval(() => go(i + 1), 5000);
  c.addEventListener('mouseenter', () => clearInterval(timer));
  c.addEventListener('mouseleave', () => timer = setInterval(() => go(i + 1), 5000));

  // Swipe
  let sx = 0;
  c.addEventListener('touchstart', e => sx = e.touches[0].clientX);
  c.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - sx;
    if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1));
  });
})();

// ---------- Live search ----------
(function () {
  const box = document.querySelector('#liveSearch');
  if (!box) return;
  const results = document.querySelector('#liveResults');
  let t;
  box.addEventListener('input', () => {
    clearTimeout(t);
    const q = box.value.trim();
    if (!q) { results.innerHTML = ''; return; }
    t = setTimeout(async () => {
      results.innerHTML = '<div class="skeleton" style="height:60px"></div>';
      const r = await fetch('api/search.php?q=' + encodeURIComponent(q));
      const data = await r.json();
      if (!data.length) { results.innerHTML = '<div class="empty"><div class="emoji">🔍</div>No matches</div>'; return; }
      results.innerHTML = data.map(x => `
        <a href="resource.php?id=${x.id}" class="card">
          <span class="pill">${x.type}</span>
          <h3>${x.title}</h3>
          <div class="meta"><span>${x.subject || ''}</span><span>${x.downloads} ⬇</span></div>
        </a>`).join('');
    }, 250);
  });
})();

// ---------- AJAX like / bookmark ----------
async function postJson(url, data) {
  const fd = new FormData();
  Object.entries(data).forEach(([k, v]) => fd.append(k, v));
  const r = await fetch(url, { method: 'POST', body: fd, headers: { 'X-CSRF-Token': window.CSRF || '' } });
  return r.json();
}
document.addEventListener('click', async (e) => {
  const likeBtn = e.target.closest('[data-like]');
  if (likeBtn) {
    const res = await postJson('api/like.php', { id: likeBtn.dataset.like });
    if (res.ok) { likeBtn.querySelector('.cnt').textContent = res.count; toast(res.liked ? 'Liked' : 'Removed like', 'success'); }
    else toast(res.error || 'Failed', 'error');
  }
  const bmBtn = e.target.closest('[data-bookmark]');
  if (bmBtn) {
    const res = await postJson('api/bookmark.php', { id: bmBtn.dataset.bookmark });
    if (res.ok) toast(res.bookmarked ? 'Bookmarked' : 'Removed bookmark', 'success');
    else toast(res.error || 'Failed', 'error');
  }
});
