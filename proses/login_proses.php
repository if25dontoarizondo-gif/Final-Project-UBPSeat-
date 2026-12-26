<?php
require __DIR__ . '/../autoload.php';

use Core\Session;
use Models\User;

Session::start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Session::cekCsrf($_POST['csrf'] ?? null)) redirect('../index.php?page=login');

$user = (new User())->attempt(trim($_POST['nim'] ?? ''), $_POST['password'] ?? '');
if (!$user) {
    Session::flash('error', 'NIM atau password salah.');
    redirect('../index.php?page=login');
}
Session::login($user);
Session::flash('success', 'Selamat datang, ' . $user['nama'] . '!');
redirect('../index.php');
