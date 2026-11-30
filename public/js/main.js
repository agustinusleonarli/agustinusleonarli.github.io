const root = document.documentElement;

// Theme toggle. Saving can fail in private windows, so the page still works without storage.
const themeBtn = document.querySelector('.theme');
const themeLabel = themeBtn.querySelector('.theme__label');
function paintThemeButton() {
  const dark = root.dataset.tema === 'gelap';
  themeBtn.setAttribute('aria-pressed', String(dark));
  themeLabel.textContent = dark ? 'Light mode' : 'Dark mode';
  themeBtn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
}
if (!root.dataset.tema) root.dataset.tema = 'terang';
paintThemeButton();
themeBtn.addEventListener('click', () => {
  root.dataset.tema = root.dataset.tema === 'gelap' ? 'terang' : 'gelap';
  try { localStorage.setItem('tema', root.dataset.tema); } catch (e) {}
  paintThemeButton();
});

// Phone menu.
const menuBtn = document.querySelector('.menu-btn');
const menu = document.getElementById('menu');
function setMenu(open) {
  menu.classList.toggle('is-open', open);
  menuBtn.setAttribute('aria-expanded', String(open));
  menuBtn.textContent = open ? 'Close' : 'Menu';
}
menuBtn.addEventListener('click', () => setMenu(!menu.classList.contains('is-open')));
menu.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && menu.classList.contains('is-open')) { setMenu(false); menuBtn.focus(); }
});

// Booking deposit demo: approving or rejecting updates the summary.
const demo = document.getElementById('demo-utj');
const demoStart = demo.querySelector('.utj__list').innerHTML;
const rupiah = (n) => 'Rp ' + n.toLocaleString('en-US');
function recount() {
  let ok = 0, wait = 0, open = 0;
  demo.querySelectorAll('.utj__row').forEach((row) => {
    const n = Number(row.dataset.nominal);
    if (row.dataset.status === 'setuju') ok += n;
    else if (!row.dataset.status) { wait += n; open++; }
  });
  demo.querySelector('[data-ok]').textContent = rupiah(ok);
  demo.querySelector('[data-wait]').textContent = rupiah(wait);
  demo.querySelector('.utj__empty').hidden = open > 0;
  demo.querySelector('.utj__reset').hidden = open > 0;
}
demo.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-aksi]');
  if (btn) {
    const row = btn.closest('.utj__row');
    const ok = btn.dataset.aksi === 'setuju';
    row.dataset.status = btn.dataset.aksi;
    row.querySelector('.utj__act').outerHTML =
      '<span class="utj__done ' + (ok ? 'utj__done--ok' : 'utj__done--no') + '">' + (ok ? 'Approved' : 'Rejected') + '</span>';
    recount();
    return;
  }
  if (e.target.closest('.utj__reset')) {
    demo.querySelector('.utj__list').innerHTML = demoStart;
    recount();
    demo.querySelector('[data-aksi]').focus();
  }
});

// Contact form: there is no backend on a static site, so it opens the visitor's mail app.
const form = document.getElementById('form-kontak');
const field = document.getElementById('pesan');
const info = document.getElementById('pesan-info');
form.addEventListener('submit', (e) => {
  e.preventDefault();
  const text = field.value.trim();
  if (text.length < 10) {
    field.setAttribute('aria-invalid', 'true');
    info.className = 'form-info form-info--error';
    info.textContent = 'Write your message first, at least 10 characters.';
    field.focus();
    return;
  }
  field.removeAttribute('aria-invalid');
  info.className = 'form-info';
  info.textContent = 'Opening your email app. If nothing opens, write to agustinusleonarli1@gmail.com directly.';
  location.href = 'mailto:agustinusleonarli1@gmail.com?subject=' + encodeURIComponent('From your portfolio') + '&body=' + encodeURIComponent(text);
});
field.addEventListener('input', () => {
  if (field.getAttribute('aria-invalid') && field.value.trim().length >= 10) {
    field.removeAttribute('aria-invalid');
    info.className = 'form-info';
    info.textContent = '';
  }
});
