<?php
require 'config/database.php'; require 'config/layout.php';
if (is_pendaftar()) { header('Location: dashboard.php'); exit; }
$err = []; $nama = ''; $nisn = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? ''); $nisn = trim($_POST['nisn'] ?? '');
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['password2'] ?? '';
    if ($nama === '' || mb_strlen($nama) > 100) $err[] = 'Nama wajib diisi (maks. 100 karakter).';
    if (!preg_match('/^\d{10}$/', $nisn)) $err[] = 'NISN harus tepat 10 digit angka.';
    if (strlen($pw) < 6) $err[] = 'Password minimal 6 karakter.';
    if ($pw !== $pw2) $err[] = 'Konfirmasi password tidak sama.';
    if (!$err) {
        $c1 = $pdo->prepare('SELECT COUNT(*) FROM akun_pendaftar WHERE nisn = ?'); $c1->execute([$nisn]);
        $c2 = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran WHERE nisn = ?');     $c2->execute([$nisn]);
        if ($c1->fetchColumn() > 0 || $c2->fetchColumn() > 0) $err[] = 'NISN sudah terdaftar. Silakan login.';
    }
    if (!$err) {
        $st = $pdo->prepare('INSERT INTO akun_pendaftar (nama, nisn, password) VALUES (?, ?, ?)');
        $st->execute([$nama, $nisn, password_hash($pw, PASSWORD_DEFAULT)]);
        flash_set('success', 'Akun berhasil dibuat. Silakan login dengan NISN dan password Anda.');
        header('Location: login.php'); exit;
    }
}
render_head('Buat Akun');
?>
<div class="container mt-5" style="max-width:480px">
  <div class="card card-form">
    <div class="card-header py-3"><h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Buat Akun Pendaftar</h5></div>
    <div class="card-body p-4">
      <div id="alertArea">
        <?php if ($err): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($err as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      </div>
      <form method="post" novalidate onsubmit="return validasiRegister(event)">
        <div class="mb-3"><label class="form-label fw-semibold" for="nama">Nama Lengkap</label>
          <input type="text" class="form-control" id="nama" name="nama" maxlength="100" value="<?= e($nama) ?>"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="nisn">NISN <small class="text-muted">(10 digit, sebagai username)</small></label>
          <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" inputmode="numeric" value="<?= e($nisn) ?>" onkeyup="this.value=this.value.replace(/\D/g,'')"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password" minlength="6"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="password2">Ulangi Password</label>
          <input type="password" class="form-control" id="password2" name="password2"></div>
        <button class="btn btn-navy w-100" type="submit">Buat Akun</button>
      </form>
      <div class="text-center mt-3 small">Sudah punya akun? <a href="login.php">Login</a></div>
    </div>
  </div>
</div>
<?php render_foot(); ?>
