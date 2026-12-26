<?php
require __DIR__ . '/../autoload.php';

use Core\Session;
use Models\Pemesanan;

Session::start();
$user = Session::user();
if (!$user || $_SERVER['REQUEST_METHOD'] !== 'POST' || !Session::cekCsrf($_POST['csrf'] ?? null)) redirect('../index.php');

$ok = (new Pemesanan())->batal((int)($_POST['id'] ?? 0), (int)$user['id']);
Session::flash($ok ? 'success' : 'error', $ok ? 'Pemesanan dibatalkan.' : 'Pemesanan tidak dapat dibatalkan.');
redirect('../index.php?page=riwayat');
