<?php
require 'config/database.php'; require 'config/layout.php';
wajib_pendaftar();
$cek = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = ?'); $cek->execute([$_SESSION['pendaftar']['nisn']]);
if ($row = $cek->fetch()) { flash_set('info', 'Anda sudah terdaftar. Berikut bukti pendaftaran Anda.'); header('Location: hasil.php?id=' . $row['id']); exit; }
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
function v($k) { global $old; return e($old[$k] ?? ''); }
function cls($k) { global $errors; return isset($errors[$k]) ? ' is-invalid' : ''; }
function msg($k) { global $errors; return isset($errors[$k]) ? e($errors[$k]) : ''; }
render_head('Formulir Pendaftaran');
?>
<div class="container mt-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card card-form">
        <div class="card-header py-3"><h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Formulir Pendaftaran Peserta Didik Baru</h5></div>
        <div class="card-body p-4">
          <div id="alertArea">
            <?php if ($errors): ?>
              <div class="alert alert-danger alert-dismissible fade show">
                <strong>Data belum valid:</strong>
                <ul class="mb-0"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php endif; ?>
          </div>

          <form id="formPendaftaran" action="konfirmasi.php" method="post" novalidate onsubmit="return validasiForm(event)">
            <div class="mb-3">
              <label class="form-label fw-semibold" for="nama_lengkap">Nama Lengkap</label>
              <input type="text" class="form-control<?= cls('nama_lengkap') ?>" id="nama_lengkap" name="nama_lengkap" maxlength="100"
                     placeholder="Contoh: Budi Santoso" value="<?= v('nama_lengkap') ?>" oninput="validasiNama(this)">
              <div class="invalid-feedback" id="fb_nama_lengkap"><?= msg('nama_lengkap') ?: 'Nama lengkap wajib diisi.' ?></div>
              <div class="valid-feedback">Nama terlihat baik.</div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="nisn">NISN <small class="text-muted">(sesuai akun login)</small></label>
                <input type="text" class="form-control<?= cls('nisn') ?>" id="nisn" name="nisn" maxlength="10" inputmode="numeric"
                       placeholder="0012345678" value="<?= e($_SESSION['pendaftar']['nisn']) ?>" readonly onkeyup="hitungNISN(this, event)">
                <div class="form-text">Jumlah digit: <span id="nisnCount" class="fw-bold">0</span>/10</div>
                <div class="invalid-feedback" id="fb_nisn"><?= msg('nisn') ?: 'NISN harus tepat 10 digit angka.' ?></div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="no_hp">Nomor HP</label>
                <input type="tel" class="form-control<?= cls('no_hp') ?>" id="no_hp" name="no_hp" maxlength="15"
                       placeholder="081234567890" value="<?= v('no_hp') ?>" oninput="filterAngka(this)">
                <div class="invalid-feedback" id="fb_no_hp"><?= msg('no_hp') ?: 'Nomor HP hanya angka (contoh: 081234567890).' ?></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="tempat_lahir">Tempat Lahir</label>
                <input type="text" class="form-control<?= cls('tempat_lahir') ?>" id="tempat_lahir" name="tempat_lahir" maxlength="50" value="<?= v('tempat_lahir') ?>">
                <div class="invalid-feedback" id="fb_tempat_lahir"><?= msg('tempat_lahir') ?: 'Tempat lahir wajib diisi.' ?></div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" class="form-control<?= cls('tanggal_lahir') ?>" id="tanggal_lahir" name="tanggal_lahir" max="<?= date('Y-m-d') ?>" value="<?= v('tanggal_lahir') ?>">
                <div class="invalid-feedback" id="fb_tanggal_lahir"><?= msg('tanggal_lahir') ?: 'Tanggal lahir wajib diisi.' ?></div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
              <?php $jk = $old['jenis_kelamin'] ?? ''; ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input<?= cls('jenis_kelamin') ?>" type="radio" name="jenis_kelamin" id="jk_l" value="Laki-laki" <?= $jk==='Laki-laki'?'checked':'' ?> onclick="logEvent('onclick','Radio jenis kelamin: Laki-laki')">
                <label class="form-check-label" for="jk_l">Laki-laki</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input<?= cls('jenis_kelamin') ?>" type="radio" name="jenis_kelamin" id="jk_p" value="Perempuan" <?= $jk==='Perempuan'?'checked':'' ?> onclick="logEvent('onclick','Radio jenis kelamin: Perempuan')">
                <label class="form-check-label" for="jk_p">Perempuan</label>
              </div>
              <div class="text-danger small mt-1 <?= isset($errors['jenis_kelamin']) ? '' : 'd-none' ?>" id="fb_jenis_kelamin">Jenis kelamin wajib dipilih.</div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" for="alamat">Alamat</label>
              <textarea class="form-control<?= cls('alamat') ?>" id="alamat" name="alamat" rows="3"><?= v('alamat') ?></textarea>
              <div class="invalid-feedback" id="fb_alamat"><?= msg('alamat') ?: 'Alamat wajib diisi.' ?></div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="asal_sekolah">Asal Sekolah</label>
                <input type="text" class="form-control<?= cls('asal_sekolah') ?>" id="asal_sekolah" name="asal_sekolah" maxlength="100" placeholder="Contoh: SMP Negeri 1" value="<?= v('asal_sekolah') ?>">
                <div class="invalid-feedback" id="fb_asal_sekolah"><?= msg('asal_sekolah') ?: 'Asal sekolah wajib diisi.' ?></div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" for="jurusan">Pilihan Jurusan</label>
                <select class="form-select<?= cls('jurusan') ?>" id="jurusan" name="jurusan" onchange="jurusanBerubah(this)">
                  <option value="">-- Pilih Jurusan --</option>
                  <option value="RPL" <?= ($old['jurusan'] ?? '')==='RPL'?'selected':'' ?>>RPL - Rekayasa Perangkat Lunak</option>
                  <option value="TKJ" <?= ($old['jurusan'] ?? '')==='TKJ'?'selected':'' ?>>TKJ - Teknik Komputer & Jaringan</option>
                </select>
                <div class="invalid-feedback" id="fb_jurusan"><?= msg('jurusan') ?: 'Pilih salah satu jurusan.' ?></div>
                <div class="form-text text-primary" id="infoJurusan"></div>
              </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
              <a href="dashboard.php" class="btn btn-outline-secondary" onclick="logEvent('onclick','Tombol Kembali ke dashboard')"><i class="bi bi-arrow-left"></i> Kembali</a>
              <button type="submit" class="btn btn-navy px-4" id="btnDaftar" onclick="logEvent('onclick','Tombol DAFTAR diklik')">Daftar <i class="bi bi-arrow-right"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Panel monitor event: membantu mendemonstrasikan 5 event ke penguji -->
    <div class="col-lg-4">
      <div class="card card-form">
        <div class="card-header"><i class="bi bi-activity me-2"></i>Event Monitor (Demo)</div>
        <div class="card-body">
          <div class="mb-3 d-flex flex-wrap gap-1">
            <span class="badge bg-secondary evt-badge" data-evt="onclick">onclick</span>
            <span class="badge bg-secondary evt-badge" data-evt="onchange">onchange</span>
            <span class="badge bg-secondary evt-badge" data-evt="oninput">oninput</span>
            <span class="badge bg-secondary evt-badge" data-evt="onsubmit">onsubmit</span>
            <span class="badge bg-secondary evt-badge" data-evt="onkeyup">onkeyup</span>
          </div>
          <div id="eventLog"><div class="text-muted small">Belum ada event. Coba ketik nama atau ganti jurusan.</div></div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php render_foot(); ?>
