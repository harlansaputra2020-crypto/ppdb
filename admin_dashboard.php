<?php
require 'config/database.php'; require 'config/layout.php';
wajib_admin();
$q = trim($_GET['q'] ?? ''); $jur = $_GET['jurusan'] ?? '';
$where = []; $par = [];
if ($q !== '') { $where[] = '(nama_lengkap LIKE ? OR nisn LIKE ? OR asal_sekolah LIKE ?)'; $like = "%$q%"; array_push($par, $like, $like, $like); }
if (in_array($jur, ['RPL','TKJ'], true)) { $where[] = 'jurusan = ?'; $par[] = $jur; }
$st = $pdo->prepare('SELECT * FROM pendaftaran' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY tanggal_daftar DESC');
$st->execute($par);
$rows = $st->fetchAll();
$s = $pdo->query("SELECT COUNT(*) total, SUM(jurusan='RPL') rpl, SUM(jurusan='TKJ') tkj,
                  SUM(jenis_kelamin='Laki-laki') l, SUM(jenis_kelamin='Perempuan') p FROM pendaftaran")->fetch();
render_head('Dashboard Admin');
?>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="section-title mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h3>
    <a href="admin_export.php" class="btn btn-light-blue"><i class="bi bi-download"></i> Export CSV</a>
  </div>

  <div class="row g-3 mb-4">
    <?php foreach ([['Total Pendaftar',$s['total'],'bi-people'],['Jurusan RPL',$s['rpl'],'bi-code-slash'],['Jurusan TKJ',$s['tkj'],'bi-hdd-network'],['Laki-laki / Perempuan',($s['l']??0).' / '.($s['p']??0),'bi-gender-ambiguous']] as $c): ?>
      <div class="col-6 col-md-3"><div class="card card-jurusan"><div class="card-body d-flex align-items-center gap-3">
        <div class="icon-circle"><i class="bi <?= $c[2] ?>"></i></div>
        <div><div class="text-muted small"><?= $c[0] ?></div><div class="fs-4 fw-bold"><?= e($c[1] ?? 0) ?></div></div>
      </div></div></div>
    <?php endforeach; ?>
  </div>

  <div class="card card-form">
    <div class="card-body">
      <form class="row g-2 mb-3" method="get">
        <div class="col-md-6"><input type="text" name="q" class="form-control" placeholder="Cari nama / NISN / asal sekolah" value="<?= e($q) ?>"></div>
        <div class="col-md-3"><select name="jurusan" class="form-select" onchange="this.form.submit()">
          <option value="">Semua Jurusan</option>
          <option value="RPL" <?= $jur==='RPL'?'selected':'' ?>>RPL</option>
          <option value="TKJ" <?= $jur==='TKJ'?'selected':'' ?>>TKJ</option></select></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-navy flex-grow-1">Cari</button><a href="admin_dashboard.php" class="btn btn-outline-secondary">Reset</a></div>
      </form>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light"><tr><th>#</th><th>Nama</th><th>NISN</th><th>JK</th><th>Asal Sekolah</th><th>No HP</th><th>Jurusan</th><th>Tgl Daftar</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
          <?php if (!$rows): ?><tr><td colspan="9" class="text-center text-muted py-4">Belum ada data pendaftar.</td></tr><?php endif; ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= $i+1 ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nisn']) ?></td>
              <td><?= e($r['jenis_kelamin']==='Laki-laki'?'L':'P') ?></td><td><?= e($r['asal_sekolah']) ?></td><td><?= e($r['no_hp']) ?></td>
              <td><span class="badge bg-primary"><?= e($r['jurusan']) ?></span></td>
              <td><?= date('d-m-Y H:i', strtotime($r['tanggal_daftar'])) ?></td>
              <td class="text-end text-nowrap">
                <a href="hasil.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="konfirmasiHapus(<?= (int)$r['id'] ?>, '<?= e(addslashes($r['nama_lengkap'])) ?>')"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="admin_hapus.php">
    <div class="modal-header bg-navy text-white"><h5 class="modal-title">Hapus Data?</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">Data pendaftar <strong id="namaHapus"></strong> akan dihapus permanen.
      <input type="hidden" name="id" id="idHapus"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"></div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Ya, Hapus</button></div>
  </form></div>
</div>
<script>
function konfirmasiHapus(id, nama) {
  document.getElementById('idHapus').value = id;
  document.getElementById('namaHapus').textContent = nama;
  new bootstrap.Modal(document.getElementById('modalHapus')).show();
}
</script>
<?php render_foot(); ?>
