<?php
require 'config/database.php'; require 'config/layout.php';
if (is_admin()) { header('Location: admin_dashboard.php'); exit; }
$err = ''; $user = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM admin WHERE username = ?'); $st->execute([$user]);
    $a = $st->fetch();
    if ($a && password_verify($pw, $a['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['pendaftar']);
        $_SESSION['admin'] = ['id' => $a['id'], 'nama' => $a['nama'], 'username' => $a['username']];
        header('Location: admin_dashboard.php'); exit;
    }
    $err = 'Username atau password salah.';
}
render_head('Login Admin');
?>
<div class="container mt-5" style="max-width:440px">
  <div class="card card-form">
    <div class="card-header py-3"><h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Login Admin</h5></div>
    <div class="card-body p-4">
      <div id="alertArea"><?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?></div>
      <form method="post" novalidate onsubmit="return validasiLogin(event)">
        <div class="mb-3"><label class="form-label fw-semibold" for="username">Username</label>
          <input type="text" class="form-control" id="username" name="username" value="<?= e($user) ?>" autocomplete="username"></div>
        <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password" autocomplete="current-password"></div>
        <button class="btn btn-navy w-100" type="submit">Masuk sebagai Admin</button>
      </form>
      <div class="text-center mt-3 small"><a href="login.php">Login Pendaftar</a></div>
    </div>
  </div>
</div>
<?php render_foot(); ?>
