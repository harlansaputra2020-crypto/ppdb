<?php require 'config/database.php'; require 'config/layout.php'; render_head('Beranda'); ?>

<section class="hero-ppdb" id="beranda">
  <!-- gelombang pink dekoratif -->
  <svg class="hero-wave" viewBox="0 0 1896 911" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <linearGradient id="gw" x1="0" y1="1" x2="1" y2="0">
        <stop offset="0" stop-color="#f0628a" stop-opacity=".02"/>
        <stop offset=".45" stop-color="#f0628a" stop-opacity=".16"/>
        <stop offset="1" stop-color="#f0628a" stop-opacity=".05"/>
      </linearGradient>
    </defs>
    <path d="M0,540 C260,690 640,780 930,640 C1150,535 1360,330 1896,170 L1896,330 C1420,470 1200,690 900,760 C560,830 210,770 0,640 Z" fill="url(#gw)"/>
    <g fill="none" stroke="#f0628a" stroke-opacity=".18" stroke-width="1.2">
      <path d="M0,560 C250,710 640,800 940,660 C1160,555 1370,350 1896,190"/>
      <path d="M0,585 C255,725 640,820 945,680 C1170,575 1380,380 1896,215"/>
      <path d="M0,610 C260,745 640,838 950,700 C1180,595 1390,410 1896,240"/>
      <path d="M0,640 C270,765 640,855 955,722 C1190,618 1400,440 1896,268"/>
    </g>
  </svg>

  <img class="hero-photo" src="assets/img/hero.png" alt="Siswa-siswi tersenyum">

  <div class="wrap">
    <div class="hero-text">
      <p class="kicker">PPDB Online Untuk Semua</p>
      <h1>PPDB Online Mandiri</h1>
      <p class="sub">Penerimaan Peserta Didik Baru Online Secara Mandiri Oleh Satuan Pendidikan</p>
    </div>
  </div>

  <div class="stats-bar">
    <div class="wrap">
      <div class="stat"><div class="num">6+</div><div class="lbl"><b>PROVINSI</b><span>Seluruh Indonesia</span></div></div>
      <div class="stat"><div class="num">10+</div><div class="lbl"><b>KAB/KOTA</b><span>Seluruh Indonesia</span></div></div>
      <div class="stat"><div class="num">14+</div><div class="lbl"><b>SEKOLAH</b><span>Seluruh Indonesia</span></div></div>
    </div>
    <a href="register.php" class="stats-cta">Berlangganan<br>Sekarang!</a>
  </div>
</section>

<section class="sec" id="tentang">
  <div class="wrap">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="eyebrow mb-2">Tentang</div>
        <h2 class="display-6 mb-3">SMK Nusantara Digital</h2>
        <p class="text-muted">Sekolah menengah kejuruan berbasis teknologi informasi yang mencetak lulusan siap kerja dan siap berwirausaha. Penerimaan Peserta Didik Baru tahun ajaran <?= date('Y') ?>/<?= date('Y')+1 ?> dilakukan sepenuhnya secara online.</p>
        <a href="formulir.php" class="btn-p solid fs-5 px-4 py-2 mt-2">DAFTAR SEKARANG</a>
      </div>
      <div class="col-lg-6">
        <ul class="list-group shadow-sm">
          <li class="list-group-item py-3"><i class="bi bi-calendar-event me-2" style="color:var(--pink)"></i><b>Pendaftaran:</b> Januari &ndash; Juni <?= date('Y') ?></li>
          <li class="list-group-item py-3"><i class="bi bi-people me-2" style="color:var(--pink)"></i><b>Kuota:</b> 72 siswa (2 jurusan)</li>
          <li class="list-group-item py-3"><i class="bi bi-file-earmark-text me-2" style="color:var(--pink)"></i><b>Syarat:</b> NISN 10 digit &amp; data diri lengkap</li>
          <li class="list-group-item py-3"><i class="bi bi-cash-coin me-2" style="color:var(--pink)"></i><b>Biaya pendaftaran:</b> Gratis</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="sec alt" id="keunggulan">
  <div class="wrap">
    <div class="text-center mb-5"><div class="eyebrow mb-2">Keunggulan</div><h2 class="display-6">Mengapa PPDB Online?</h2></div>
    <div class="row g-4">
      <?php foreach ([['bi-lightning-charge','Cepat & Mudah','Daftar dari mana saja tanpa antre, cukup isi formulir online.'],
                      ['bi-shield-check','Aman','Data tersimpan di database dan dilindungi akun login pribadi.'],
                      ['bi-patch-check','Validasi Otomatis','NISN dicek 10 digit dan tidak boleh ganda, langsung saat mengisi.'],
                      ['bi-printer','Bukti Pendaftaran','Bukti pendaftaran langsung tersedia dan dapat dicetak.']] as $f): ?>
        <div class="col-md-6 col-lg-3"><div class="feature">
          <div class="icon-circle"><i class="bi <?= $f[0] ?>"></i></div>
          <h5 class="fw-bold"><?= $f[1] ?></h5><p class="text-muted mb-0"><?= $f[2] ?></p>
        </div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" id="sekolah">
  <div class="wrap">
    <div class="text-center mb-5"><div class="eyebrow mb-2">Sekolah Peserta</div><h2 class="display-6">SMK Nusantara Digital &ndash; Pilihan Jurusan</h2></div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-5"><div class="feature">
        <div class="icon-circle"><i class="bi bi-code-slash"></i></div>
        <h5 class="fw-bold">RPL &ndash; Rekayasa Perangkat Lunak</h5>
        <p class="text-muted">Belajar pemrograman web, mobile, basis data, dan rekayasa sistem.</p>
        <a href="formulir.php" class="btn-p outline">Daftar RPL</a>
      </div></div>
      <div class="col-md-5"><div class="feature">
        <div class="icon-circle"><i class="bi bi-hdd-network"></i></div>
        <h5 class="fw-bold">TKJ &ndash; Teknik Komputer &amp; Jaringan</h5>
        <p class="text-muted">Belajar jaringan, server, keamanan siber, dan perakitan komputer.</p>
        <a href="formulir.php" class="btn-p outline">Daftar TKJ</a>
      </div></div>
    </div>
    <div class="text-center mt-5"><a href="formulir.php" class="btn-p solid fs-5 px-5 py-2">DAFTAR SEKARANG</a></div>
  </div>
</section>

<section class="sec alt" id="kontak">
  <div class="wrap">
    <div class="text-center mb-4"><div class="eyebrow mb-2">Hubungi Kami</div><h2 class="display-6">Butuh Bantuan?</h2></div>
    <div class="row g-4 text-center">
      <div class="col-md-4"><div class="feature"><div class="icon-circle mx-auto"><i class="bi bi-geo-alt"></i></div><h6 class="fw-bold">Alamat</h6><p class="text-muted mb-0">Jl. Pendidikan No. 1, Ponorogo, Jawa Timur</p></div></div>
      <div class="col-md-4"><div class="feature"><div class="icon-circle mx-auto"><i class="bi bi-telephone"></i></div><h6 class="fw-bold">Telepon / WhatsApp</h6><p class="text-muted mb-0">0812-3456-7890</p></div></div>
      <div class="col-md-4"><div class="feature"><div class="icon-circle mx-auto"><i class="bi bi-envelope"></i></div><h6 class="fw-bold">Email</h6><p class="text-muted mb-0">ppdb@smknusantara.sch.id</p></div></div>
    </div>
  </div>
</section>
<?php render_foot(); ?>
