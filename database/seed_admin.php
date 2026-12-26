<?php

require __DIR__ . '/../autoload.php';

if (PHP_SAPI !== 'cli') exit('Jalankan lewat terminal.');
[$f, $nim, $pass, $nama] = $argv + [null, '000001', 'admin123', 'Admin UBP'];

$db = Core\Database::get();
$db->prepare("INSERT INTO users (nim, nama, password, role) VALUES (?,?,?, 'admin')
              ON DUPLICATE KEY UPDATE password = VALUES(password), role = 'admin'")
   ->execute([$nim, $nama, password_hash($pass, PASSWORD_DEFAULT)]);
echo "Admin siap. NIM: $nim\n";
