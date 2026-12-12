<?php
require 'config/database.php'; require 'config/auth.php';
wajib_admin();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="data_pendaftar_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['ID','Nama Lengkap','NISN','Tempat Lahir','Tanggal Lahir','Jenis Kelamin','Alamat','Asal Sekolah','No HP','Jurusan','Tanggal Daftar']);
foreach ($pdo->query('SELECT * FROM pendaftaran ORDER BY id') as $r) {
    // "'" mencegah formula injection di Excel
    foreach ($r as $k => $v) { if (is_string($v) && preg_match('/^[=+\-@]/', $v)) $r[$k] = "'" . $v; }
    fputcsv($out, $r);
}
fclose($out);
