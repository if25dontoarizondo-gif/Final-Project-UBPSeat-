<?php
use Core\Session;
use Models\Kelas;

$m = new Kelas();
$daftar = $m->all();
$edit = isset($_GET['edit']) ? $m->find((int)$_GET['edit']) : null;
?>
<h2>Kelola kelas</h2>

<section class="card">
  <h3><?= $edit ? 'Ubah kelas' : 'Tambah kelas' ?></h3>
  <form method="post" action="proses/kelas_proses.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <label>Nama ruang <input name="nama" required maxlength="40" value="<?= e($edit['nama'] ?? '') ?>"></label>
    <label>Mata kuliah / info <input name="info" required maxlength="100" value="<?= e($edit['info'] ?? '') ?>"></label>
    <label>Foto ruang (JPG/PNG/WEBP, maks 2 MB) <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"></label>
    <button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah' ?></button>
    <?php if ($edit): ?><a class="btn ghost" href="index.php?page=admin">Batal</a><?php endif; ?>
  </form>
</section>

<table class="tbl">
  <tr><th>Foto</th><th>Ruang</th><th>Info</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $k): ?>
  <tr>
    <td><?php if ($k['gambar']): ?><img src="uploads/<?= e($k['gambar']) ?>" alt="" width="64"><?php endif; ?></td>
    <td><?= e($k['nama']) ?></td>
    <td><?= e($k['info']) ?></td>
    <td class="aksi">
      <a class="chip" href="index.php?page=admin&edit=<?= (int)$k['id'] ?>">Ubah</a>
      <form method="post" action="proses/kelas_proses.php" onsubmit="return confirm('Hapus kelas dan semua pemesanannya?')">
        <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
        <button class="chip">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
