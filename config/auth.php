<?php
// Helper autentikasi, flash message, dan CSRF
require_once __DIR__ . '/database.php';

function is_admin()     { return !empty($_SESSION['admin']); }
function is_pendaftar() { return !empty($_SESSION['pendaftar']); }

function wajib_admin() {
    if (!is_admin()) { flash_set('warning', 'Silakan login sebagai admin terlebih dahulu.'); header('Location: admin_login.php'); exit; }
}
function wajib_pendaftar() {
    if (!is_pendaftar()) { flash_set('warning', 'Silakan login terlebih dahulu untuk mengakses halaman ini.'); header('Location: login.php'); exit; }
}
function flash_set($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }
function flash_get() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_cek() {
    return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
}
