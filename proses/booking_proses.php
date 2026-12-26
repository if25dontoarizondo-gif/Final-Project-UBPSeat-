<?php

require __DIR__ . '/../autoload.php';

use Core\Session;
use Models\Pemesanan;

Session::start();
$user = Session::user();
if (!$user) redirect('../index.php?page=login');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Session::cekCsrf($_POST['csrf'] ?? null)) redirect('../index.php');

$kelasId = (int)($_POST['kelas_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jam     = $_POST['jam'] ?? '';
$kursi   = array_filter(explode(',', $_POST['kursi'] ?? ''));
$balik   = "../index.php?" . http_build_query(['kelas' => $kelasId, 'tanggal' => $tanggal, 'jam' => $jam]);

try {
    $kode = (new Pemesanan())->buat((int)$user['id'], $kelasId, $tanggal, $jam, $kursi);
    Session::flash('success', "Pemesanan berhasil! Kode booking: $kode");
    redirect('../index.php?page=riwayat');
} catch (Throwable $e) {
    Session::flash('error', $e->getMessage());
    redirect($balik);
}