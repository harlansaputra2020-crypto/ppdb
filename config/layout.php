<?php
require_once __DIR__ . '/auth.php';

function render_head($title) { ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | PPDB Online Mandiri</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="topbar">
  <div class="wrap">
    <a class="brand-tab" href="index.php"><img src="assets/img/logo.png" alt="PPDB Online Mandiri"></a>
    <nav class="menu">
      <a href="index.php#beranda"    data-spy="beranda">Beranda</a>
      <a href="index.php#tentang"    data-spy="tentang">Tentang</a>
      <a href="index.php#keunggulan" data-spy="keunggulan">Keunggulan</a>
      <a href="index.php#sekolah"    data-spy="sekolah">Sekolah Peserta</a>
      <a href="index.php#kontak"     data-spy="kontak">Hubungi Kami</a>
    </nav>
    <div class="actions">
      <?php if (is_admin()): ?>
        <a href="admin_dashboard.php" class="btn-p outline">Dashboard Admin</a>
        <a href="logout.php" class="btn-p solid">Keluar</a>
      <?php elseif (is_pendaftar()): ?>
        <a href="dashboard.php" class="btn-p outline"><?= e($_SESSION['pendaftar']['nama']) ?></a>
        <a href="logout.php" class="btn-p solid">Keluar</a>
      <?php else: ?>
        <a href="register.php" class="btn-p outline">Berlangganan</a>
        <a href="login.php" class="btn-p solid">Masuk</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<?php if ($f = flash_get()): ?>
  <div class="container mt-3">
    <div class="alert alert-<?= e($f[0]) ?> alert-dismissible fade show mb-0">
      <?= e($f[1]) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
<?php endif; ?>
<?php }

function render_foot() { ?>
<footer class="text-center py-3 mt-5 small" style="background:#1f2a3d;color:rgba(255,255,255,.7)">
  &copy; <?= date('Y') ?> PPDB Online Mandiri &middot; SMK Nusantara Digital &middot; <a href="admin_login.php" class="text-white-50">Login Admin</a>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
<?php }