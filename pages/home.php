<?php
use Core\Session;
use Models\Kelas;
use Models\Pemesanan;
use Models\DenahKursi;

$c = cfg();
$modelKelas = new Kelas();
$daftarKelas = $modelKelas->all();

$kelasId = (int)($_GET['kelas'] ?? 0);
$tanggal = $_GET['tanggal'] ?? '';
$jam     = $_GET['jam'] ?? '';

$daftarTanggal = [];
for ($i = 0; $i < $c['hari']; $i++) $daftarTanggal[] = date('Y-m-d', strtotime("+$i day"));

$kelas = $kelasId ? $modelKelas->find($kelasId) : null;
$siap  = $kelas && in_array($tanggal, $daftarTanggal, true) && in_array($jam, $c['jam'], true)
         && strtotime("$tanggal $jam") > time();
$terisi = $siap ? (new Pemesanan())->kursiTerisi($kelasId, $tanggal, $jam) : [];

$link = fn(array $o) => 'index.php?' . http_build_query(array_filter(
    array_merge(['kelas' => $kelasId ?: null, 'tanggal' => $tanggal, 'jam' => $jam], $o),
    fn($v) => $v !== null && $v !== ''
));
?>
<section class="step">
  <h2>Pilih kelas</h2>
  <div class="class-list">
    <?php foreach ($daftarKelas as $k): ?>
      <a class="class-card <?= $kelasId === (int)$k['id'] ? 'active' : '' ?>" href="<?= e($link(['kelas' => $k['id'], 'jam' => null])) ?>">
        <?php if (!empty($k['gambar'])): ?><img src="uploads/<?= e($k['gambar']) ?>" alt=""><?php endif; ?>
        <strong><?= e($k['nama']) ?></strong>
        <span><?= e($k['info']) ?> · <?= (int)$k['kapasitas'] ?> kursi</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="step">
  <h2>Pilih jadwal</h2>
  <div class="chips">
    <?php foreach ($daftarTanggal as $t): ?>
      <a class="chip <?= $t === $tanggal ? 'active' : '' ?>" href="<?= e($link(['tanggal' => $t, 'jam' => null])) ?>"><?= e(tanggalIndo($t)) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="chips">
    <?php foreach ($c['jam'] as $j):
      $lewat = $tanggal === date('Y-m-d') && $j <= date('H:i'); ?>
      <?php if ($lewat): ?>
        <span class="chip disabled"><?= e($j) ?></span>
      <?php else: ?>
        <a class="chip <?= $j === $jam ? 'active' : '' ?>" href="<?= e($link(['jam' => $j])) ?>"><?= e($j) ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="step">
  <h2>Pilih kursi <?php if ($siap): ?><small><?= DenahKursi::total() - count($terisi) ?> dari <?= DenahKursi::total() ?> kursi tersedia</small><?php endif; ?></h2>

  <?php if (!$siap): ?>
    <p class="muted">Pilih kelas, tanggal, dan jam untuk melihat denah kursi.</p>
  <?php else: ?>
    <div class="screen-wrap"><div class="screen"></div><p class="screen-label">PAPAN TULIS / DOSEN</p></div>

    <form method="post" action="proses/booking_proses.php" id="formBooking" data-max="<?= (int)$c['max_pilih'] ?>">
      <input type="hidden" name="csrf" value="<?= e(Session::csrf()) ?>">
      <input type="hidden" name="kelas_id" value="<?= $kelasId ?>">
      <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
      <input type="hidden" name="jam" value="<?= e($jam) ?>">
      <input type="hidden" name="kursi" id="inpKursi">

      <div class="seat-map">
        <?php foreach ($c['baris'] as $b): ?>
          <div class="row"><span class="row-label"><?= $b ?></span>
            <?php for ($n = 1; $n <= $c['kolom']; $n++): $kode = $b . $n; $booked = in_array($kode, $terisi, true); ?>
              <button type="button" class="seat <?= $booked ? 'booked' : '' ?>" data-kode="<?= $kode ?>" <?= $booked ? 'disabled' : '' ?> aria-label="Kursi <?= $kode ?>"><?= $n ?></button>
              <?php if (in_array($n, $c['lorong'], true)): ?><span class="aisle"></span><?php endif; ?>
            <?php endfor; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <ul class="legend">
        <li><span class="seat sample"></span>Tersedia</li>
        <li><span class="seat sample selected"></span>Pilihanmu</li>
        <li><span class="seat sample booked"></span>Terisi</li>
      </ul>

      <div class="checkout">
        <div class="checkout-info">
          <strong><?= e($kelas['nama']) ?></strong>
          <span><?= e(tanggalIndo($tanggal, true)) ?> · <?= e($jam) ?></span>
          <span class="sum-seats" id="sumSeats">Belum ada kursi dipilih</span>
        </div>
        <?php if (Core\Session::user()): ?>
          <button class="btn" id="btnBook" disabled>Pesan kursi</button>
        <?php else: ?>
          <a class="btn" href="index.php?page=login">Masuk untuk memesan</a>
        <?php endif; ?>
      </div>
    </form>
  <?php endif; ?>
</section>
