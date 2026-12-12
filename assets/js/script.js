/* ===== Event Handling PPDB =====
   onclick, onchange, oninput, onsubmit, onkeyup
   Semua dipasang lewat atribut HTML agar mudah ditunjukkan ke penguji. */

// Catat event ke panel Event Monitor (jika ada) dan konsol
function logEvent(nama, detail) {
  console.log('[' + nama + '] ' + detail);
  var log = document.getElementById('eventLog');
  if (log) {
    if (log.querySelector('.text-muted')) log.innerHTML = '';
    var div = document.createElement('div');
    div.className = 'item';
    var jam = new Date().toLocaleTimeString('id-ID');
    div.textContent = jam + ' | ' + nama + ': ' + detail;
    log.insertBefore(div, log.firstChild);
    while (log.children.length > 30) log.removeChild(log.lastChild);
  }
  var badge = document.querySelector('.evt-badge[data-evt="' + nama + '"]');
  if (badge) { badge.classList.add('active'); setTimeout(function () { badge.classList.remove('active'); }, 400); }
}

// Alert / notifikasi Bootstrap
function showAlert(pesan, tipe) {
  var area = document.getElementById('alertArea');
  if (!area) return;
  area.innerHTML = '<div class="alert alert-' + tipe + ' alert-dismissible fade show">' + pesan +
    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
  area.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function setValid(el, ok, pesan) {
  el.classList.toggle('is-invalid', !ok);
  el.classList.toggle('is-valid', ok);
  var fb = document.getElementById('fb_' + el.id);
  if (fb && pesan) fb.textContent = pesan;
}

// oninput: validasi langsung saat mengetik nama
function validasiNama(el) {
  var v = el.value.trim();
  logEvent('oninput', 'Nama diketik: "' + el.value + '"');
  if (v === '') setValid(el, false, 'Nama lengkap wajib diisi.');
  else if (!/^[A-Za-z\s.',-]+$/.test(v)) setValid(el, false, 'Nama hanya boleh berisi huruf.');
  else setValid(el, true);
}

// onkeyup: respons saat tombol dilepas (hitung digit NISN)
function hitungNISN(el, ev) {
  el.value = el.value.replace(/\D/g, '');
  document.getElementById('nisnCount').textContent = el.value.length;
  logEvent('onkeyup', 'Tombol "' + (ev && ev.key ? ev.key : '?') + '" dilepas, NISN ' + el.value.length + '/10 digit');
  if (el.value.length === 0) { el.classList.remove('is-valid', 'is-invalid'); return; }
  setValid(el, el.value.length === 10, 'NISN harus tepat 10 digit angka.');
}

// oninput: hanya karakter nomor untuk No HP
function filterAngka(el) {
  el.value = el.value.replace(/[^0-9+]/g, '');
  logEvent('oninput', 'Nomor HP: ' + el.value);
  if (el.value === '') { el.classList.remove('is-valid', 'is-invalid'); return; }
  setValid(el, /^(\+62|62|0)[0-9]{8,13}$/.test(el.value), 'Nomor HP hanya angka (contoh: 081234567890).');
}

// onchange: deteksi pilihan jurusan
function jurusanBerubah(el) {
  var info = document.getElementById('infoJurusan');
  var teks = { RPL: 'Anda memilih RPL: fokus pemrograman & pengembangan aplikasi.',
               TKJ: 'Anda memilih TKJ: fokus jaringan komputer & server.' };
  info.textContent = teks[el.value] || '';
  logEvent('onchange', 'Jurusan dipilih: ' + (el.value || '(kosong)'));
  setValid(el, el.value !== '');
  if (el.value === '') el.classList.remove('is-valid');
}

// onsubmit: validasi seluruh form sebelum dikirim
function validasiForm(ev) {
  logEvent('onsubmit', 'Form dikirim, memeriksa validasi...');
  var f = document.getElementById('formPendaftaran');
  var err = [];
  function cek(id, ok, pesan) {
    var el = document.getElementById(id);
    setValid(el, ok, pesan);
    if (!ok) err.push(pesan);
  }
  cek('nama_lengkap', f.nama_lengkap.value.trim() !== '', 'Nama lengkap wajib diisi.');
  cek('nisn', /^\d{10}$/.test(f.nisn.value.trim()), 'NISN harus tepat 10 digit angka.');
  cek('tempat_lahir', f.tempat_lahir.value.trim() !== '', 'Tempat lahir wajib diisi.');
  cek('tanggal_lahir', f.tanggal_lahir.value !== '', 'Tanggal lahir wajib diisi.');
  cek('alamat', f.alamat.value.trim() !== '', 'Alamat wajib diisi.');
  cek('asal_sekolah', f.asal_sekolah.value.trim() !== '', 'Asal sekolah wajib diisi.');
  cek('no_hp', /^(\+62|62|0)[0-9]{8,13}$/.test(f.no_hp.value.trim()), 'Nomor HP hanya angka (contoh: 081234567890).');
  cek('jurusan', f.jurusan.value !== '', 'Pilih salah satu jurusan.');

  var jk = f.querySelector('input[name="jenis_kelamin"]:checked');
  var fbJk = document.getElementById('fb_jenis_kelamin');
  if (!jk) { err.push('Jenis kelamin wajib dipilih.'); fbJk.classList.remove('d-none'); }
  else fbJk.classList.add('d-none');

  if (err.length > 0) {
    showAlert('<strong>Formulir belum lengkap/valid:</strong><ul class="mb-0"><li>' + err.join('</li><li>') + '</li></ul>', 'danger');
    logEvent('onsubmit', 'DITOLAK: ' + err.length + ' kesalahan');
    return false; // batalkan pengiriman
  }
  logEvent('onsubmit', 'Validasi lolos, lanjut ke konfirmasi');
  return true;
}

// onclick: tampilkan Bootstrap Modal pada halaman konfirmasi
function tampilModalKonfirmasi() {
  logEvent('onclick', 'Tombol Konfirmasi diklik, modal ditampilkan');
  var m = new bootstrap.Modal(document.getElementById('modalKonfirmasi'));
  m.show();
}

// Inisialisasi: hitung ulang digit NISN bila form terisi kembali
document.addEventListener('DOMContentLoaded', function () {
  var n = document.getElementById('nisn');
  if (n) document.getElementById('nisnCount').textContent = n.value.length;
  var j = document.getElementById('jurusan');
  if (j && j.value) jurusanBerubah(j);
});

/* ===== Validasi form login & register (onsubmit) ===== */
function formKosong(fields) {
  var kosong = fields.filter(function (id) { return document.getElementById(id).value.trim() === ''; });
  fields.forEach(function (id) {
    document.getElementById(id).classList.toggle('is-invalid', kosong.indexOf(id) !== -1);
  });
  return kosong;
}
function validasiLogin(ev) {
  var ids = document.getElementById('nisn') ? ['nisn', 'password'] : ['username', 'password'];
  logEvent('onsubmit', 'Form login dikirim');
  if (formKosong(ids).length) { showAlert('Semua kolom wajib diisi.', 'danger'); return false; }
  if (ids[0] === 'nisn' && !/^\d{10}$/.test(document.getElementById('nisn').value)) {
    document.getElementById('nisn').classList.add('is-invalid');
    showAlert('NISN harus tepat 10 digit angka.', 'danger'); return false;
  }
  return true;
}
function validasiRegister(ev) {
  logEvent('onsubmit', 'Form buat akun dikirim');
  var err = [];
  if (formKosong(['nama', 'nisn', 'password', 'password2']).length) err.push('Semua kolom wajib diisi.');
  if (!/^\d{10}$/.test(document.getElementById('nisn').value)) err.push('NISN harus tepat 10 digit angka.');
  if (document.getElementById('password').value.length < 6) err.push('Password minimal 6 karakter.');
  if (document.getElementById('password').value !== document.getElementById('password2').value) err.push('Konfirmasi password tidak sama.');
  if (err.length) { showAlert('<ul class="mb-0"><li>' + err.join('</li><li>') + '</li></ul>', 'danger'); return false; }
  return true;
}

/* ===== Scroll-spy: menu navbar menyala sesuai bagian yang sedang dilihat ===== */
document.addEventListener('DOMContentLoaded', function () {
  var topbar = document.querySelector('.topbar');
  var links  = document.querySelectorAll('.topbar .menu a[data-spy]');
  var items  = [];

  links.forEach(function (l) {
    var el = document.getElementById(l.getAttribute('data-spy'));
    if (el) items.push({ el: el, link: l });
  });

  function onScroll() {
    topbar.classList.toggle('scrolled', window.scrollY > 10);
    if (!items.length) return;

    var y = window.scrollY + 120, aktif = items[0];
    items.forEach(function (it) { if (it.el.offsetTop <= y) aktif = it; });
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
      aktif = items[items.length - 1];
    }
    links.forEach(function (l) { l.classList.remove('active'); });
    aktif.link.classList.add('active');
  }

  items.forEach(function (it) {
    it.link.addEventListener('click', function (e) {
      e.preventDefault();
      it.el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      history.replaceState(null, '', '#' + it.el.id);
    });
  });

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
});