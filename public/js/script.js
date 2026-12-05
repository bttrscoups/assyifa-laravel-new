// Navbar berubah saat di-scroll
const navbar = document.getElementById('navbar');
const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 30);
window.addEventListener('scroll', onScroll); onScroll();

// Menu mobile
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
burger.addEventListener('click', () => menu.classList.toggle('open'));
menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => menu.classList.remove('open')));

// Animasi muncul saat di-scroll
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('show'); io.unobserve(e.target); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// Hitung angka statistik
const counters = document.querySelectorAll('[data-count]');
const co = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    const el = e.target, target = +el.dataset.count, suffix = el.dataset.suffix || '';
    const plain = el.dataset.plain === '1';
    let start = null;
    const step = (t) => {
      start = start || t;
      const p = Math.min((t - start) / 1400, 1);
      el.textContent = Math.floor(p * target) + (p === 1 ? suffix : '');
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
    co.unobserve(el);
  });
}, { threshold: 0.6 });
counters.forEach(c => co.observe(c));

// Tahun otomatis di footer
document.getElementById('year').textContent = new Date().getFullYear();

// Floating button: kembali ke atas
const backToTop = document.getElementById('backToTop');
if (backToTop) {
  const toggleBackToTop = () => backToTop.classList.toggle('show', window.scrollY > 400);
  window.addEventListener('scroll', toggleBackToTop, { passive: true });
  toggleBackToTop();
  backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ===== Hero slider: geser (drag/swipe), panah, titik, keyboard, autoplay =====
(function () {
  const viewport = document.getElementById('shViewport');
  const track = document.getElementById('shTrack');
  if (!viewport || !track) return;
  const slides = track.children, total = slides.length;
  const dotsWrap = document.getElementById('shDots');
  let index = 0, startX = 0, startY = 0, dx = 0, dragging = false, locked = false, timer = null;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const dots = [...slides].map((_, i) => {
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'sh-dot'; b.setAttribute('role', 'tab');
    b.setAttribute('aria-label', 'Foto ' + (i + 1));
    b.addEventListener('click', () => { go(i); restart(); });
    dotsWrap.appendChild(b); return b;
  });

  function render(extra = 0) {
    track.style.transform = `translate3d(calc(${-index * 100}% + ${extra}px),0,0)`;
    dots.forEach((d, i) => { d.classList.toggle('active', i === index); d.setAttribute('aria-selected', i === index); });
    [...slides].forEach((sl, i) => sl.classList.toggle('is-active', i === index));
  }
  function go(i) { index = (i + total) % total; render(); }
  const next = () => go(index + 1), prev = () => go(index - 1);
  function start() { clearInterval(timer); timer = setInterval(next, 5000); }
  function stop() { clearInterval(timer); }
  function restart() { stop(); start(); }

  document.getElementById('shNext').addEventListener('click', () => { next(); restart(); });
  document.getElementById('shPrev').addEventListener('click', () => { prev(); restart(); });

  viewport.addEventListener('pointerdown', (e) => {
    if (e.target.closest('a,button')) return;
    dragging = true; locked = false; dx = 0; startX = e.clientX; startY = e.clientY;
    stop();
  });
  viewport.addEventListener('pointermove', (e) => {
    if (!dragging) return;
    dx = e.clientX - startX;
    if (!locked && Math.abs(dx) > 8 && Math.abs(dx) > Math.abs(e.clientY - startY)) {
      locked = true; viewport.setPointerCapture(e.pointerId);
      viewport.classList.add('dragging'); track.classList.add('no-anim');
    }
    if (locked) {
      // tahanan di ujung kiri/kanan
      const edge = (index === 0 && dx > 0) || (index === total - 1 && dx < 0);
      render(edge ? dx * 0.35 : dx);
    }
  });
  function end() {
    if (!dragging) return;
    dragging = false;
    viewport.classList.remove('dragging'); track.classList.remove('no-anim');
    const threshold = Math.min(viewport.clientWidth * 0.15, 90);
    if (locked && dx < -threshold) go(Math.min(index + 1, total - 1));
    else if (locked && dx > threshold) go(Math.max(index - 1, 0));
    else render();
    locked = false; start();
  }
  viewport.addEventListener('pointerup', end);
  viewport.addEventListener('pointercancel', end);

  document.addEventListener('keydown', (e) => {
    if (window.scrollY > window.innerHeight * 0.6) return;
    if (e.key === 'ArrowRight') { next(); restart(); }
    if (e.key === 'ArrowLeft') { prev(); restart(); }
  });
  document.addEventListener('visibilitychange', () => document.hidden ? stop() : restart());

  render(); start();
})();

// ===== Dropdown menu (Profil, Program) =====
(function () {
  const subs = [...document.querySelectorAll('.has-sub')];
  if (!subs.length) return;
  const closeAll = () => subs.forEach((s) => {
    s.classList.remove('open');
    s.querySelector('.sub-toggle').setAttribute('aria-expanded', 'false');
  });
  subs.forEach((s) => {
    const btn = s.querySelector('.sub-toggle');
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !s.classList.contains('open');
      closeAll();
      s.classList.toggle('open', willOpen);
      btn.setAttribute('aria-expanded', willOpen);
    });
    s.querySelectorAll('.submenu a').forEach((a) => a.addEventListener('click', closeAll));
  });
  document.addEventListener('click', (e) => { if (!e.target.closest('.has-sub')) closeAll(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });
})();

// ===== Galeri: carousel berita (geser sendiri, bisa di-swipe/drag, panah, titik) =====
(function () {
  const track = document.getElementById('newsTrack');
  if (!track) return;
  const cards = [...track.children];
  const dotsWrap = document.getElementById('newsDots');
  const ctrl = document.querySelector('.news-ctrl');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let timer = null, dots = [];

  const gap = () => parseFloat(getComputedStyle(track).columnGap) || 0;
  const step = () => cards[0].getBoundingClientRect().width + gap();
  const maxScroll = () => track.scrollWidth - track.clientWidth;
  const overflowing = () => maxScroll() > 4;

  function buildDots() {
    dotsWrap.innerHTML = ''; dots = [];
    const visible = Math.max(1, Math.round(track.clientWidth / step()));
    const count = Math.max(1, cards.length - visible + 1);
    for (let i = 0; i < count; i++) {
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'news-dot'; b.setAttribute('role', 'tab');
      b.setAttribute('aria-label', 'Berita ' + (i + 1));
      b.addEventListener('click', () => { track.scrollTo({ left: i * step(), behavior: 'smooth' }); restart(); });
      dotsWrap.appendChild(b); dots.push(b);
    }
    const show = overflowing();
    dotsWrap.hidden = !show; ctrl.hidden = !show;
    updateDots();
  }
  function updateDots() {
    const i = Math.min(dots.length - 1, Math.round(track.scrollLeft / step()));
    dots.forEach((d, n) => { d.classList.toggle('active', n === i); d.setAttribute('aria-selected', n === i); });
  }
  let ticking = false;
  track.addEventListener('scroll', () => {
    if (ticking) return; ticking = true;
    requestAnimationFrame(() => { updateDots(); ticking = false; });
  }, { passive: true });

  function next() {
    if (!overflowing()) return;
    if (track.scrollLeft >= maxScroll() - 4) track.scrollTo({ left: 0, behavior: 'smooth' });
    else track.scrollBy({ left: step(), behavior: 'smooth' });
  }
  function prev() {
    if (!overflowing()) return;
    if (track.scrollLeft <= 4) track.scrollTo({ left: maxScroll(), behavior: 'smooth' });
    else track.scrollBy({ left: -step(), behavior: 'smooth' });
  }
  function start() { if (reduce) return; clearInterval(timer); timer = setInterval(next, 4500); }
  function stop() { clearInterval(timer); }
  function restart() { stop(); start(); }

  document.getElementById('newsNext').addEventListener('click', () => { next(); restart(); });
  document.getElementById('newsPrev').addEventListener('click', () => { prev(); restart(); });

  // Swipe di layar sentuh sudah ditangani scroll-snap; drag mouse ditambahkan di sini
  let down = false, moved = false, startX = 0, startLeft = 0;
  track.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    down = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft; stop();
  });
  window.addEventListener('pointermove', (e) => {
    if (!down) return;
    const dx = e.clientX - startX;
    if (!moved && Math.abs(dx) > 5) { moved = true; track.classList.add('grabbing'); }
    if (moved) track.scrollLeft = startLeft - dx;
  });
  window.addEventListener('pointerup', () => {
    if (!down) return;
    down = false;
    if (moved) {
      track.classList.remove('grabbing');
      const i = Math.round(track.scrollLeft / step());
      track.scrollTo({ left: i * step(), behavior: 'smooth' });
    }
    start();
  });
  // Cegah klik tautan setelah menggeser dengan mouse
  track.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);

  track.addEventListener('mouseenter', stop);
  track.addEventListener('mouseleave', () => { if (!down) start(); });
  track.addEventListener('touchstart', stop, { passive: true });
  track.addEventListener('touchend', start, { passive: true });
  track.addEventListener('focusin', stop);
  track.addEventListener('focusout', start);
  document.addEventListener('visibilitychange', () => document.hidden ? stop() : restart());
  window.addEventListener('resize', buildDots);

  buildDots(); start();
})();

// ===== Fasilitas: lightbox foto =====
(function () {
  const items = document.querySelectorAll('[data-lightbox]');
  const box = document.getElementById('lightbox');
  if (!items.length || !box) return;
  const img = document.getElementById('lightboxImg'), cap = document.getElementById('lightboxCap');
  const open = (el) => {
    img.src = el.dataset.full; img.alt = el.dataset.caption || ''; cap.textContent = el.dataset.caption || '';
    box.hidden = false; document.body.style.overflow = 'hidden';
  };
  const close = () => { box.hidden = true; img.src = ''; document.body.style.overflow = ''; };
  items.forEach((el) => {
    el.addEventListener('click', () => open(el));
    el.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(el); } });
  });
  box.addEventListener('click', (e) => { if (e.target === box || e.target.id === 'lightboxClose') close(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !box.hidden) close(); });
})();
