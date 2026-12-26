<?php
require __DIR__ . '/autoload.php';

use Core\Session;

Session::start();

$halaman = ['home', 'login', 'register', 'riwayat', 'admin'];
$page = $_GET['page'] ?? 'home';
if (!in_array($page, $halaman, true)) $page = 'home';


if (!Session::user() && !in_array($page, ['login', 'register'], true)) {
    redirect('index.php?page=login');
}

if ($page === 'admin' && !Session::isAdmin()) {
    Session::flash('error', 'Halaman khusus admin.');
    redirect('index.php');
}

require __DIR__ . '/includes/header.php';
require __DIR__ . "/pages/$page.php";
require __DIR__ . '/includes/footer.php';