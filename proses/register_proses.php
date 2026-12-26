<?php
require __DIR__ . '/../autoload.php';

use Core\Session;
use Models\User;

Session::start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Session::cekCsrf($_POST['csrf'] ?? null)) redirect('../index.php?page=register');

try {
    (new User())->register(trim($_POST['nim'] ?? ''), $_POST['nama'] ?? '', $_POST['password'] ?? '');
    Session::flash('success', 'Pendaftaran berhasil. Silakan masuk.');
    redirect('../index.php?page=login');
} catch (InvalidArgumentException $e) {
    Session::flash('error', $e->getMessage());
    redirect('../index.php?page=register');
}
