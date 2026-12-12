<?php
// Koneksi database (PDO + prepared statement) dan fungsi validasi server-side
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$DB_HOST = 'localhost';
$DB_NAME = 'db_ppdb';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif di XAMPP dan db_ppdb sudah di-import. Detail: ' . htmlspecialchars($e->getMessage()));
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Ambil & bersihkan input dari $_POST
function ambil_input(array $src): array {
    $f = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
    $out = [];
    foreach ($f as $k) { $out[$k] = trim($src[$k] ?? ''); }
    return $out;
}

// Validasi server-side (PHP). Mengembalikan array pesan error.
function validasi_pendaftaran(array $d, PDO $pdo): array {
    $err = [];
    foreach ($d as $k => $v) {
        if ($v === '') { $err[$k] = ucwords(str_replace('_', ' ', $k)) . ' wajib diisi.'; }
    }
    if (!isset($err['nama_lengkap']) && mb_strlen($d['nama_lengkap']) > 100) $err['nama_lengkap'] = 'Nama maksimal 100 karakter.';
    if (!isset($err['nisn'])) {
        if (!preg_match('/^\d{10}$/', $d['nisn'])) {
            $err['nisn'] = 'NISN harus tepat 10 digit angka.';
        } else {
            $st = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran WHERE nisn = ?');
            $st->execute([$d['nisn']]);
            if ($st->fetchColumn() > 0) $err['nisn'] = 'NISN sudah terdaftar. Tidak boleh mendaftar dua kali.';
        }
    }
    if (!isset($err['tempat_lahir']) && mb_strlen($d['tempat_lahir']) > 50) $err['tempat_lahir'] = 'Tempat lahir maksimal 50 karakter.';
    if (!isset($err['tanggal_lahir'])) {
        $dt = DateTime::createFromFormat('Y-m-d', $d['tanggal_lahir']);
        if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_lahir'] || $dt > new DateTime('today')) {
            $err['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
        }
    }
    if (!isset($err['jenis_kelamin']) && !in_array($d['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $err['jenis_kelamin'] = 'Jenis kelamin tidak valid.';
    if (!isset($err['asal_sekolah']) && mb_strlen($d['asal_sekolah']) > 100) $err['asal_sekolah'] = 'Asal sekolah maksimal 100 karakter.';
    if (!isset($err['no_hp']) && !preg_match('/^(\+62|62|0)[0-9]{8,13}$/', $d['no_hp'])) $err['no_hp'] = 'Nomor HP hanya angka (contoh: 081234567890).';
    if (!isset($err['jurusan']) && !in_array($d['jurusan'], ['RPL','TKJ'], true)) $err['jurusan'] = 'Jurusan harus RPL atau TKJ.';
    return $err;
}
