<?php
require __DIR__ . '/../autoload.php';

use Core\Session;
use Core\Upload;
use Models\Kelas;

Session::start();
if (!Session::isAdmin() || $_SERVER['REQUEST_METHOD'] !== 'POST' || !Session::cekCsrf($_POST['csrf'] ?? null)) redirect('../index.php');

$m  = new Kelas();
$id = (int)($_POST['id'] ?? 0);

try {
    if (($_POST['aksi'] ?? '') === 'hapus') {
        $m->hapus($id);
        Session::flash('success', 'Kelas dihapus.');
    } else {
        $m->simpan($_POST['nama'] ?? '', $_POST['info'] ?? '', Upload::gambar($_FILES['gambar'] ?? []), $id ?: null);
        Session::flash('success', 'Data kelas disimpan.');
    }
} catch (InvalidArgumentException $e) {
    Session::flash('error', $e->getMessage());
}
redirect('../index.php?page=admin');
