/* 4you — interaksi front-end (tanpa build step) */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const csrf = $('meta[name="csrf-token"]')?.content;
  const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Toast ---------- */
  const toastWrap = $('.toast-wrap');
  function toast(msg, ms = 2600) {
    if (!toastWrap || !msg) return;
    const t = document.createElement('div');
    t.className = 'toast';
    t.innerHTML = '<span class="ti"><svg class="i"><use href="#i-check"/></svg></span><span></span>';
    t.lastChild.textContent = msg;
    toastWrap.appendChild(t);
    setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 320); }, ms);
  }
  window.toast = toast;
  $$('[data-toast]').forEach(el => toast(el.dataset.toast));
  try { const k = sessionStorage.getItem('4you_toast'); if (k) { sessionStorage.removeItem('4you_toast'); toast(k); } } catch (e) {}

  async function api(url, opts = {}) {
    const res = await fetch(url, {
      method: opts.method || 'GET',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, ...(opts.body ? { 'Content-Type': 'application/json' } : {}) },
      body: opts.body ? JSON.stringify(opts.body) : undefined,
      credentials: 'same-origin',
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw Object.assign(new Error(data.message || 'Terjadi kesalahan'), { data });
    return data;
  }

  /* ---------- Ripple pada tombol ---------- */
  document.addEventListener('pointerdown', e => {
    const b = e.target.closest('.btn');
    if (!b || reduce) return;
    const r = b.getBoundingClientRect(), s = Math.max(r.width, r.height);
    const span = document.createElement('span');
    span.className = 'ripple';
    span.style.cssText = `width:${s}px;height:${s}px;left:${e.clientX - r.left - s / 2}px;top:${e.clientY - r.top - s / 2}px`;
    b.appendChild(span);
    setTimeout(() => span.remove(), 600);
  });

  /* ---------- Stagger animasi masuk ---------- */
  $$('[data-stagger]').forEach(box => [...box.children].forEach((c, i) => { c.classList.add('rise'); c.style.setProperty('--i', Math.min(i, 12)); }));

  /* ---------- Keranjang (AJAX) ---------- */
  const cartUrl = document.body.dataset.cartUrl;
  function qtyHTML(id, q) {
    return q
      ? `<div class="qty"><button type="button" class="qb" data-cart="${id}" data-delta="-1" aria-label="Kurangi">−</button><b>${q}</b><button type="button" class="qb f" data-cart="${id}" data-delta="1" aria-label="Tambah">+</button></div>`
      : `<button type="button" class="qb" data-cart="${id}" data-delta="1" aria-label="Tambah ke keranjang">+</button>`;
  }
  function updateBar(d) {
    const bar = $('.cbar');
    if (!bar) return;
    bar.classList.toggle('off', d.count < 1);
    $('.phone')?.classList.toggle('has-bar', d.count > 0);
    const n = $('[data-bar-count]', bar), s = $('[data-bar-sub]', bar);
    if (n) { n.textContent = d.count + ' item'; n.classList.remove('bump'); void n.offsetWidth; n.classList.add('bump'); }
    if (s) s.textContent = d.subtotal_fmt;
  }
  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-cart]');
    if (!b || !cartUrl) return;
    e.preventDefault();
    const id = b.dataset.cart, delta = +b.dataset.delta;
    b.disabled = true;
    try {
      const d = await api(cartUrl, { method: 'POST', body: { menu_id: +id, delta } });
      $$(`[data-qty="${id}"]`).forEach(w => {
        w.innerHTML = qtyHTML(id, d.qty);
        const num = $('b', w); if (num) num.classList.add('bump');
      });
      if (delta > 0 && d.qty === 1) toast(d.nama + ' masuk keranjang');
      updateBar(d);
      // halaman keranjang
      const row = $(`[data-row="${id}"]`);
      if (row) {
        const it = $('[data-item-total]', row); if (it) it.textContent = d.item_fmt;
        if (d.qty === 0) { row.classList.add('gone'); setTimeout(() => { row.remove(); $$('[data-group]').forEach(g => { if (!$('[data-row]', g)) g.remove(); }); if (d.count === 0) location.reload(); }, 380); }
      }
      $$('[data-sum="subtotal"]').forEach(x => x.textContent = d.subtotal_fmt);
      $$('[data-sum="total"]').forEach(x => { x.textContent = d.total_fmt; x.classList.remove('bump'); void x.offsetWidth; x.classList.add('bump'); });
      $$('[data-sum="diskon"]').forEach(x => { x.textContent = '−' + d.diskon_fmt; x.closest('div').classList.toggle('hide', !d.diskon); });
    } catch (err) {
      toast(err.message);
    } finally { b.disabled = false; }
  });

  /* ---------- Filter chip (menu kantin) ---------- */
  $$('[data-filter-group]').forEach(group => {
    const target = $(group.dataset.filterGroup);
    group.addEventListener('click', e => {
      const c = e.target.closest('[data-filter]');
      if (!c) return;
      $$('[data-filter]', group).forEach(x => x.classList.toggle('on', x === c));
      const v = c.dataset.filter;
      let shown = 0;
      $$('[data-cat]', target).forEach((it, i) => {
        const ok = v === 'Semua' || it.dataset.cat === v;
        if (ok) { it.classList.remove('hide'); it.classList.remove('rise'); void it.offsetWidth; it.classList.add('rise'); it.style.setProperty('--i', shown++); }
        else it.classList.add('hide');
      });
      const empty = $('[data-filter-empty]', target.parentElement);
      if (empty) empty.classList.toggle('hide', shown > 0);
    });
  });

  /* ---------- Carousel banner ---------- */
  $$('.banners').forEach(box => {
    const track = $('.btrack', box), dots = $$('.bdots button', box);
    if (!track || dots.length < 2) return;
    let i = 0, timer;
    const go = n => { i = (n + dots.length) % dots.length; track.scrollTo({ left: track.children[i].offsetLeft - track.offsetLeft, behavior: reduce ? 'auto' : 'smooth' }); };
    const play = () => { clearInterval(timer); if (!reduce) timer = setInterval(() => go(i + 1), 4200); };
    track.addEventListener('scroll', () => {
      const n = Math.round(track.scrollLeft / track.clientWidth);
      if (n !== i) i = n;
      dots.forEach((d, k) => d.classList.toggle('on', k === n));
    }, { passive: true });
    dots.forEach((d, k) => d.addEventListener('click', () => { go(k); play(); }));
    track.addEventListener('pointerdown', () => clearInterval(timer));
    track.addEventListener('pointerup', play);
    play();
  });

  /* ---------- Sheet / modal ---------- */
  function openSheet(id) { const s = document.getElementById(id); if (s) { s.classList.add('on'); setTimeout(() => $('input:not([type=hidden]),button', s.querySelector('.in'))?.focus(), 250); } }
  function closeSheet(s) { s.classList.remove('on'); }
  document.addEventListener('click', e => {
    const o = e.target.closest('[data-sheet]');
    if (o) { e.preventDefault(); openSheet(o.dataset.sheet); return; }
    const sh = e.target.closest('.sheet');
    if (sh && (e.target === sh || e.target.closest('[data-close]'))) closeSheet(sh);
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') $$('.sheet.on').forEach(closeSheet); });

  /* ---------- Konfirmasi custom ---------- */
  const conf = $('#confirm-sheet');
  let pendingForm = null;
  document.addEventListener('submit', e => {
    const f = e.target;
    if (f.dataset.confirm && conf && !f.dataset.ok) {
      e.preventDefault();
      pendingForm = f;
      $('[data-confirm-text]', conf).textContent = f.dataset.confirm;
      openSheet('confirm-sheet');
    }
  });
  $('[data-confirm-yes]')?.addEventListener('click', () => { if (pendingForm) { pendingForm.dataset.ok = 1; closeSheet(conf); pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit(); } });

  /* ---------- Tombol loading saat submit ---------- */
  document.addEventListener('submit', e => {
    const f = e.target;
    if (e.defaultPrevented || f.dataset.noload !== undefined) return;
    const b = f.querySelector('button[type=submit].btn, button:not([type]).btn');
    if (b && !f.dataset.pay) { b.style.width = b.offsetWidth + 'px'; b.innerHTML = '<span class="spinner"></span>'; b.classList.add('disabled'); }
  });

  /* ---------- Pembayaran ---------- */
  const payForm = $('form[data-pay]');
  if (payForm) {
    const qr = $('[data-pane="qris"]'), ew = $('[data-pane="ewallet"]'), lbl = $('[data-pay-label]'), ewn = $$('[data-ew-name]');
    payForm.addEventListener('change', e => {
      if (e.target.name !== 'metode') return;
      const m = e.target.value;
      qr.classList.toggle('hide', m !== 'QRIS'); ew.classList.toggle('hide', m === 'QRIS');
      ewn.forEach(x => x.textContent = m);
      lbl.textContent = 'Bayar dengan ' + m;
    });
    payForm.addEventListener('submit', e => {
      if (payForm.dataset.ok) return;
      e.preventDefault();
      const ov = $('#pay-overlay');
      ov.classList.add('on');
      setTimeout(() => { $('[data-ov="proses"]', ov).classList.add('hide'); $('[data-ov="ok"]', ov).classList.remove('hide'); }, 1500);
      setTimeout(() => { payForm.dataset.ok = 1; payForm.submit(); }, 2500);
    });
  }
  $$('[data-countdown]').forEach(el => {
    const end = new Date(el.dataset.countdown).getTime();
    const t = () => {
      const r = Math.max(0, end - Date.now());
      el.textContent = String(Math.floor(r / 60000)).padStart(2, '0') + ':' + String(Math.floor(r / 1000) % 60).padStart(2, '0');
      el.classList.toggle('low', r < 60000);
      if (!r) { clearInterval(iv); const b = $('[data-pay-btn]'); if (b) { b.classList.add('disabled'); b.textContent = 'Waktu bayar habis'; } setTimeout(() => location.reload(), 1500); }
    };
    const iv = setInterval(t, 1000); t();
  });

  /* ---------- Lacak pesanan (polling) ---------- */
  const lacak = $('[data-lacak]');
  if (lacak) {
    const pts = [[50, 118], [50, 64], [128, 64], [128, 30]];
    const seg = pts.slice(1).map((p, i) => Math.hypot(p[0] - pts[i][0], p[1] - pts[i][1]));
    const L = seg.reduce((a, b) => a + b, 0);
    const along = t => { let r = t * L; for (let i = 0; i < seg.length; i++) { if (r <= seg[i]) { const f = r / seg[i]; return [pts[i][0] + (pts[i + 1][0] - pts[i][0]) * f, pts[i][1] + (pts[i + 1][1] - pts[i][1]) * f]; } r -= seg[i]; } return pts[pts.length - 1]; };
    const dot = $('#kdot'), eta = $('[data-eta]'), ESTIMASI = 8 * 60;
    let last = lacak.dataset.status, diantarDetik = null, t0 = Date.now();
    const texts = {
      dibayar: 'Menunggu kantin menerima pesanan…', disiapkan: 'Pesanan sedang disiapkan kantin', siap_antar: 'Pesanan siap, mencari kurir terdekat…',
      tiba: 'Kurir sudah tiba di titik kumpul!', selesai: 'Pesanan selesai. Selamat makan!', batal: 'Pesanan dibatalkan',
    };
    function draw(d) {
      const step = d.step, st = d.status;
      $$('.steps i').forEach((x, k) => x.classList.toggle('on', k <= step));
      $$('.steps s').forEach((x, k) => x.classList.toggle('on', k < step));
      $$('.stl span').forEach((x, k) => x.classList.toggle('on', k <= step));
      let p = 0;
      if (st === 'siap_antar') p = .04;
      if (st === 'diantar') { const el = (diantarDetik ?? 0) + (Date.now() - t0) / 1000; p = Math.min(.92, .08 + el / ESTIMASI); }
      if (step === 2) p = 1;
      const [x, y] = along(p);
      if (dot) dot.setAttribute('transform', `translate(${x} ${y})`);
      if (eta) {
        if (st === 'diantar') { const sisa = Math.max(1, Math.ceil((ESTIMASI - ((diantarDetik ?? 0) + (Date.now() - t0) / 1000)) / 60)); eta.textContent = 'Estimasi tiba: ' + sisa + ' menit'; }
        else eta.textContent = texts[st] || d.label;
      }
      $('[data-siap-btn]')?.classList.toggle('hide', step < 2);
      $('[data-batal-form]')?.classList.toggle('hide', st !== 'dibayar');
      if (d.kurir) {
        const k = $('[data-kurir]');
        if (k) { k.classList.remove('hide'); $('[data-kurir-nama]', k).textContent = d.kurir.nama; $('[data-kurir-av]', k).textContent = d.kurir.nama.split(' ').slice(0, 2).map(s => s[0]).join('').toUpperCase(); $$('[data-kurir-phone]').forEach(x => x.textContent = d.kurir.phone || '-'); }
      }
    }
    async function poll() {
      try {
        const d = await api(lacak.dataset.lacak);
        diantarDetik = d.diantar_detik; t0 = Date.now();
        if (d.status !== last) {
          if (d.status === 'tiba') { toast('Kurir sudah tiba! Tunjukkan kode ambilmu.'); setTimeout(() => location.href = d.siap_url, 1600); }
          else toast('Status: ' + d.label);
          last = d.status;
        }
        draw(d);
      } catch (e) { /* abaikan, coba lagi */ }
    }
    draw({ status: last, step: +lacak.dataset.step, label: '', kurir: null });
    poll(); setInterval(poll, 4000);
    setInterval(() => { if (last === 'diantar') draw({ status: last, step: 1, label: '' }); }, 1000);
  }

  /* ---------- Polling dashboard kantin / kurir ---------- */
  const pollEl = $('[data-poll]');
  if (pollEl) {
    let tanda = pollEl.dataset.tanda;
    setInterval(async () => {
      if ($('.sheet.on') || document.activeElement?.matches('input,textarea,select')) return;
      try {
        const d = await api(pollEl.dataset.poll);
        const now = d.tanda ?? d.status;
        if (now !== tanda) {
          try { sessionStorage.setItem('4you_toast', pollEl.dataset.pollMsg || 'Ada pembaruan pesanan'); } catch (e) {}
          location.reload();
        }
      } catch (e) {}
    }, 6000);
  }

  /* ---------- Count-up angka statistik ---------- */
  $$('[data-count]').forEach(el => {
    const target = +el.dataset.count, money = el.dataset.money !== undefined;
    if (reduce || !target) { el.textContent = money ? rp(target) : target.toLocaleString('id-ID'); return; }
    const dur = 900, t0 = performance.now();
    const f = now => { const p = Math.min(1, (now - t0) / dur), v = target * (1 - Math.pow(1 - p, 3)); el.textContent = money ? rp(v) : Math.round(v).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(f); };
    requestAnimationFrame(f);
  });

  /* ---------- Toggle via AJAX (switch tersedia / aktif) ---------- */
  document.addEventListener('change', async e => {
    const sw = e.target.closest('[data-toggle-url]');
    if (!sw) return;
    try {
      const d = await api(sw.dataset.toggleUrl, { method: 'POST' });
      const on = d.tersedia ?? d.aktif;
      sw.checked = !!on;
      const card = sw.closest('[data-toggle-card]');
      if (card) card.classList.toggle('off', !on);
      const lab = card && $('[data-toggle-label]', card);
      if (lab) lab.textContent = on ? (sw.dataset.on || 'Aktif') : (sw.dataset.off || 'Nonaktif');
      toast(on ? (sw.dataset.msgOn || 'Diaktifkan') : (sw.dataset.msgOff || 'Dinonaktifkan'));
    } catch (err) { sw.checked = !sw.checked; toast(err.message); }
  });

  /* ---------- Password show/hide ---------- */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-pw]');
    if (!b) return;
    const inp = b.parentElement.querySelector('input');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    b.setAttribute('aria-label', inp.type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');
  });

  /* ---------- Register: field per peran ---------- */
  const roleBox = $('[data-roles]');
  if (roleBox) {
    const sync = () => { const v = $('input[name=role]:checked', roleBox)?.value; $$('[data-for-role]').forEach(f => f.classList.toggle('hide', !f.dataset.forRole.split(',').includes(v))); };
    roleBox.addEventListener('change', sync); sync();
  }

  /* ---------- Login demo cepat ---------- */
  $$('[data-demo]').forEach(b => b.addEventListener('click', () => {
    const f = $('#login-form'); if (!f) return;
    f.email.value = b.dataset.demo; f.password.value = 'password';
    f.email.classList.add('bump'); setTimeout(() => f.requestSubmit ? f.requestSubmit() : f.submit(), 250);
  }));

  /* ---------- Preview gambar upload ---------- */
  $$('.drop input[type=file]').forEach(inp => {
    const box = inp.closest('.drop');
    ['dragenter', 'dragover'].forEach(ev => box.addEventListener(ev, () => box.classList.add('over')));
    ['dragleave', 'drop'].forEach(ev => box.addEventListener(ev, () => box.classList.remove('over')));
    inp.addEventListener('change', () => {
      const f = inp.files[0]; if (!f) return;
      const url = URL.createObjectURL(f);
      let img = $('img', box); if (!img) { img = document.createElement('img'); box.prepend(img); }
      img.src = url;
      $$('[data-preview-img]').forEach(p => { p.style.backgroundImage = `url(${url})`; p.classList.add('img'); });
    });
  });

  /* ---------- Live preview banner (admin) ---------- */
  const bform = $('[data-banner-form]');
  if (bform) {
    const pv = $('[data-preview]');
    const set = () => {
      const g = n => bform.elements[n]?.value || '';
      pv.style.setProperty('background-color', g('warna_dari'));
      if (!pv.classList.contains('img')) pv.style.backgroundImage = `linear-gradient(120deg, ${g('warna_dari')}, ${g('warna_ke')})`;
      $('[data-pv="judul"]', pv).textContent = g('judul') || 'Judul banner';
      $('[data-pv="subjudul"]', pv).textContent = g('subjudul');
      const l = $('[data-pv="label"]', pv); l.textContent = g('label'); l.classList.toggle('hide', !g('label'));
      $('[data-pv="label"]', pv).style.color = g('warna_dari');
      const ic = bform.querySelector('input[name=ikon]:checked')?.value || 'burger';
      $('[data-pv="ikon"]', pv).setAttribute('href', '#f-' + ic);
    };
    bform.addEventListener('input', e => {
      if (e.target.type === 'color') { const t = bform.querySelector(`input[type=text][data-color="${e.target.name}"]`); if (t) t.value = e.target.value.toUpperCase(); }
      if (e.target.dataset.color) { const c = bform.elements[e.target.dataset.color]; if (/^#[0-9a-f]{6}$/i.test(e.target.value)) c.value = e.target.value; }
      set();
    });
    bform.addEventListener('change', set);
    $$('[data-swatch]').forEach(s => s.addEventListener('click', () => {
      const [a, b] = s.dataset.swatch.split(',');
      bform.elements.warna_dari.value = a; bform.elements.warna_ke.value = b;
      $$('input[data-color]', bform).forEach(t => t.value = bform.elements[t.dataset.color].value.toUpperCase());
      pv.classList.remove('bump'); void pv.offsetWidth; pv.classList.add('bump'); set();
    }));
    const hapus = bform.elements.hapus_gambar;
    hapus?.addEventListener('change', () => { if (hapus.checked) { pv.classList.remove('img'); set(); } });
    set();
  }

  /* ---------- Drag & drop urutan banner ---------- */
  const blist = $('[data-sortable]');
  if (blist) {
    let drag = null;
    blist.addEventListener('dragstart', e => { drag = e.target.closest('.brow'); drag?.classList.add('drag'); });
    blist.addEventListener('dragend', () => { drag?.classList.remove('drag'); $$('.brow', blist).forEach(r => r.classList.remove('over')); });
    blist.addEventListener('dragover', e => {
      e.preventDefault();
      const over = e.target.closest('.brow'); if (!over || over === drag) return;
      const r = over.getBoundingClientRect();
      blist.insertBefore(drag, e.clientY > r.top + r.height / 2 ? over.nextSibling : over);
    });
    blist.addEventListener('drop', async e => {
      e.preventDefault();
      const ids = $$('.brow', blist).map(r => +r.dataset.id);
      $$('[data-urut]', blist).forEach((x, i) => x.textContent = i + 1);
      try { await api(blist.dataset.sortable, { method: 'POST', body: { ids } }); toast('Urutan banner disimpan'); } catch (err) { toast(err.message); }
    });
  }

  /* ---------- Sidebar panel (mobile) ---------- */
  $$('[data-nav-toggle]').forEach(b => b.addEventListener('click', () => $('.panel')?.classList.toggle('nav-on')));
  $('.scrim')?.addEventListener('click', () => $('.panel')?.classList.remove('nav-on'));

  /* ---------- Kurir: input kode ---------- */
  $$('.kodein input').forEach(i => i.addEventListener('input', () => { i.value = i.value.toUpperCase(); }));
  $$('[data-shake]').forEach(el => { el.classList.add('shake'); el.querySelector('input')?.focus(); });
})();
