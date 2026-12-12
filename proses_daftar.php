<?php
require 'config/database.php'; require 'config/auth.php'; wajib_pendaftar();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: formulir.php'); exit; }

$data = ambil_input($_POST);
$data['nisn'] = $_SESSION['pendaftar']['nisn']; // NISN selalu dari akun login
$errors = validasi_pendaftaran($data, $pdo); // validasi ulang di server (termasuk NISN duplikat)
if ($errors) {
    $_SESSION['errors'] = $errors; $_SESSION['old'] = $data;
    header('Location: formulir.php'); exit;
}

try {
    $sql = 'INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
            VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)';
    $st = $pdo->prepare($sql);
    $st->execute($data);
    $id = (int)$pdo->lastInsertId();
    unset($_SESSION['old'], $_SESSION['errors']);
    header('Location: hasil.php?id=' . $id . '&baru=1'); exit;
} catch (PDOException $ex) {
    // 23000 / 1062 = pelanggaran UNIQUE (NISN ganda)
    $_SESSION['errors'] = ($ex->getCode() == 23000)
        ? ['nisn' => 'NISN sudah terdaftar. Tidak boleh mendaftar dua kali.']
        : ['umum' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'];
    $_SESSION['old'] = $data;
    header('Location: formulir.php'); exit;
}
