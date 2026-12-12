<?php
require 'config/database.php'; require 'config/layout.php';
if (!is_admin()) wajib_pendaftar();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM pendaftaran WHERE id = ?');
$st->execute([$id]);
$d = $st->fetch();
if (!$d || (!is_admin() && $d['nisn'] !== $_SESSION['pendaftar']['nisn'])) { header('Location: ' . (is_admin() ? 'admin_dashboard.php' : 'dashboard.php')); exit; }
$noReg = 'PPDB-' . date('Y', strtotime($d['tanggal_daftar'])) . '-' . str_pad($d['id'], 4, '0', STR_PAD_LEFT);
render_head('Hasil Pendaftaran');
?>
<div class="container mt-4" style="max-width:820px">
  <?php if (isset($_GET['baru'])): ?>
  <div class="alert alert-success alert-dismissible fade show no-print" id="alertSukses">
    <i class="bi bi-check-circle-fill me-1"></i><strong>Pendaftaran berhasil!</strong> Data Anda telah tersimpan.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="bukti p-4">
    <div class="text-center mb-3">
      <h4 class="fw-bold text-navy mb-0" style="color:var(--navy)">BUKTI PENDAFTARAN PPDB</h4>
      <div class="text-muted">SMK Nusantara Digital</div>
      <div class="fs-4 fw-bold mt-2"><?= e($noReg) ?></div>
    </div>
    <table class="table table-bordered table-konfirmasi mb-0">
      <tr><th>Nama Lengkap</th><td><?= e($d['nama_lengkap']) ?></td></tr>
      <tr><th>NISN</th><td><?= e($d['nisn']) ?></td></tr>
      <tr><th>Tempat, Tanggal Lahir</th><td><?= e($d['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($d['tanggal_lahir'])) ?></td></tr>
      <tr><th>Jenis Kelamin</th><td><?= e($d['jenis_kelamin']) ?></td></tr>
      <tr><th>Alamat</th><td><?= nl2br(e($d['alamat'])) ?></td></tr>
      <tr><th>Asal Sekolah</th><td><?= e($d['asal_sekolah']) ?></td></tr>
      <tr><th>Nomor HP</th><td><?= e($d['no_hp']) ?></td></tr>
      <tr><th>Jurusan Pilihan</th><td><span class="badge bg-primary fs-6"><?= e($d['jurusan']) ?></span></td></tr>
      <tr><th>Waktu Pendaftaran</th><td><?= date('d-m-Y H:i:s', strtotime($d['tanggal_daftar'])) ?></td></tr>
    </table>
  </div>
  <div class="d-flex justify-content-between mt-3 no-print">
    <a href="<?= is_admin() ? 'admin_dashboard.php' : 'dashboard.php' ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <button class="btn btn-navy" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Bukti</button>
  </div>
</div>
<?php render_foot(); ?>
