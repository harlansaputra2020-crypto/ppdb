<?php
require 'config/database.php'; require 'config/auth.php'; wajib_pendaftar(); require 'config/layout.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: formulir.php'); exit; }

$data = ambil_input($_POST);
$data['nisn'] = $_SESSION['pendaftar']['nisn']; // NISN selalu dari akun login
$errors = validasi_pendaftaran($data, $pdo); // validasi PHP (server-side)
$_SESSION['old'] = $data;                    // agar form terisi lagi bila kembali
if ($errors) {
    $_SESSION['errors'] = $errors;
    header('Location: formulir.php'); exit;
}
$label = [
  'nama_lengkap'=>'Nama Lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat Lahir','tanggal_lahir'=>'Tanggal Lahir',
  'jenis_kelamin'=>'Jenis Kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal Sekolah','no_hp'=>'Nomor HP','jurusan'=>'Pilihan Jurusan'
];
render_head('Konfirmasi Data');
?>
<div class="container mt-4" style="max-width:820px">
  <div class="card card-form">
    <div class="card-header py-3"><h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Konfirmasi Data Pendaftaran</h5></div>
    <div class="card-body p-4">
      <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>Periksa kembali data Anda sebelum dikirim.</div>
      <table class="table table-bordered table-konfirmasi">
        <?php foreach ($label as $k => $l): ?>
          <tr><th><?= $l ?></th><td><?= nl2br(e($k==='tanggal_lahir' ? date('d-m-Y', strtotime($data[$k])) : $data[$k])) ?></td></tr>
        <?php endforeach; ?>
      </table>

      <form id="formKirim" action="proses_daftar.php" method="post">
        <?php foreach ($data as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
        <div class="d-flex justify-content-between">
          <a href="formulir.php" class="btn btn-outline-secondary" onclick="logEvent('onclick','Kembali ke formulir')"><i class="bi bi-arrow-left"></i> Kembali / Ubah Data</a>
          <button type="button" class="btn btn-navy px-4" id="btnKonfirmasi" onclick="tampilModalKonfirmasi()">Konfirmasi <i class="bi bi-check2-circle"></i></button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap Modal Konfirmasi -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-navy text-white">
        <h5 class="modal-title"><i class="bi bi-question-circle me-2"></i>Kirim Pendaftaran?</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Apakah data atas nama <strong><?= e($data['nama_lengkap']) ?></strong> (NISN <?= e($data['nisn']) ?>) sudah benar dan siap dikirim?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formKirim" class="btn btn-light-blue" onclick="logEvent('onclick','Ya, kirim data')">Ya, Kirim</button>
      </div>
    </div>
  </div>
</div>
<?php render_foot(); ?>
