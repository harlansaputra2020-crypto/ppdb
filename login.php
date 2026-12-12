<?php
require 'config/database.php'; require 'config/layout.php';
if (is_pendaftar()) { header('Location: dashboard.php'); exit; }
$err = ''; $nisn = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisn = trim($_POST['nisn'] ?? ''); $pw = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM akun_pendaftar WHERE nisn = ?'); $st->execute([$nisn]);
    $u = $st->fetch();
    if ($u && password_verify($pw, $u['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['admin']);
        $_SESSION['pendaftar'] = ['id' => $u['id'], 'nama' => $u['nama'], 'nisn' => $u['nisn']];
        header('Location: dashboard.php'); exit;
    }
    $err = 'NISN atau password salah.';
}
render_head('Login Pendaftar');
?>
<div class="container mt-5" style="max-width:440px">
  <div class="card card-form">
    <div class="card-header py-3"><h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Login Pendaftar</h5></div>
    <div class="card-body p-4">
      <div id="alertArea"><?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?></div>
      <form method="post" novalidate onsubmit="return validasiLogin(event)">
        <div class="mb-3"><label class="form-label fw-semibold" for="nisn">NISN</label>
          <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" inputmode="numeric" value="<?= e($nisn) ?>" onkeyup="this.value=this.value.replace(/\D/g,'')"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password"></div>
        <button class="btn btn-navy w-100" type="submit">Masuk</button>
      </form>
      <div class="text-center mt-3 small">Belum punya akun? <a href="register.php">Buat akun</a> &middot; <a href="admin_login.php">Login Admin</a></div>
    </div>
  </div>
</div>
<?php render_foot(); ?>
