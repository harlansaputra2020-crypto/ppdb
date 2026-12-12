<?php
require 'config/database.php'; require 'config/layout.php';
wajib_pendaftar();
$st = $pdo->prepare('SELECT * FROM pendaftaran WHERE nisn = ?'); $st->execute([$_SESSION['pendaftar']['nisn']]);
$d = $st->fetch();
render_head('Dashboard Pendaftar');
?>
<div class="container mt-4" style="max-width:820px">
  <h3 class="section-title mb-3">Halo, <?= e($_SESSION['pendaftar']['nama']) ?> 👋</h3>
  <div class="card card-form">
    <div class="card-body p-4">
      <p class="mb-1 text-muted">NISN</p><p class="fw-bold fs-5"><?= e($_SESSION['pendaftar']['nisn']) ?></p>
      <?php if ($d): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-1"></i>Anda sudah terdaftar pada jurusan <strong><?= e($d['jurusan']) ?></strong> pada <?= date('d-m-Y H:i', strtotime($d['tanggal_daftar'])) ?>.</div>
        <a href="hasil.php?id=<?= (int)$d['id'] ?>" class="btn btn-navy"><i class="bi bi-file-earmark-text"></i> Lihat Bukti Pendaftaran</a>
      <?php else: ?>
        <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i>Anda belum mengisi formulir pendaftaran.</div>
        <a href="formulir.php" class="btn btn-navy"><i class="bi bi-pencil-square"></i> Isi Formulir Pendaftaran</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php render_foot(); ?>
