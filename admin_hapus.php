<?php
require 'config/database.php'; require 'config/auth.php';
wajib_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_cek()) { flash_set('danger', 'Permintaan tidak valid.'); header('Location: admin_dashboard.php'); exit; }
$st = $pdo->prepare('DELETE FROM pendaftaran WHERE id = ?');
$st->execute([(int)($_POST['id'] ?? 0)]);
flash_set('success', 'Data pendaftar berhasil dihapus.');
header('Location: admin_dashboard.php'); exit;
