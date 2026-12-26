<?php
use Core\Session;
$user  = Session::user();
$flash = Session::getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(cfg('nama_app')) ?> – Booking Kursi Kelas</title>
  <link rel="icon" type="image/png" href="image/logo.png">
  <link rel="stylesheet" href="css/style.css">
  <style>.brand-logo{width:36px;height:36px;border-radius:50%;background:#fff;padding:2px;display:block}.brand{gap:10px}</style>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><img class="brand-logo" src="image/logo.png" alt="UBP Seat"> <span>UBP Seat</span></a>
  <nav class="nav">
    <a href="index.php">Pesan</a>
    <?php if ($user): ?>
      <a href="index.php?page=riwayat">Riwayat</a>
      <?php if (Session::isAdmin()): ?><a href="index.php?page=admin">Admin</a><?php endif; ?>
      <span class="who"><?= e($user['nama']) ?></span>
      <a href="proses/logout.php">Keluar</a>
    <?php else: ?>
      <a href="index.php?page=login">Masuk</a>
      <a href="index.php?page=register">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($flash): ?>
  <div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>