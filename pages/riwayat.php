<?php
use Core\Session;
use Models\Pemesanan;

$list = (new Pemesanan())->riwayat(Session::user()['id']);
?>
<h2>Riwayat pemesanan</h2>
<?php if (!$list): ?>
  <p class="muted">Belum ada pemesanan.</p>
<?php endif; ?>
<?php foreach ($list as $p):
  $aktif = strtotime("{$p['tanggal']} {$p['jam']}") > time(); ?>
  <article class="card ticket">
    <p class="ticket-head">E-TIKET KURSI · <?= e($p['kode_booking']) ?></p>
    <h3><?= e($p['kelas']) ?></h3>
    <dl>
      <dt>Mata kuliah</dt><dd><?= e($p['info']) ?></dd>
      <dt>Tanggal</dt><dd><?= e(tanggalIndo($p['tanggal'], true)) ?></dd>
      <dt>Jam</dt><dd><?= e($p['jam']) ?></dd>
      <dt>Kursi</dt><dd><?= e($p['kursi']) ?></dd>
    </dl>
    <?php if ($aktif): ?>
      <form method="post" action="proses/batal_proses.php" onsubmit="return confirm('Batalkan pemesanan ini?')">
        <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <button class="btn ghost">Batalkan</button>
      </form>
    <?php else: ?><span class="muted">Sesi sudah selesai</span><?php endif; ?>
  </article>
<?php endforeach; ?>
