<?php
namespace Models;

use Core\Model;
use InvalidArgumentException;

class User extends Model
{
    public function findByNim(string $nim): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE nim = ?');
        $st->execute([$nim]);
        return $st->fetch() ?: null;
    }

    public function register(string $nim, string $nama, string $password): void
    {
        if (!preg_match('/^[0-9]{6,15}$/', $nim)) throw new InvalidArgumentException('NIM harus 6-15 digit angka.');
        if (strlen(trim($nama)) < 3)              throw new InvalidArgumentException('Nama minimal 3 karakter.');
        if (strlen($password) < 6)                throw new InvalidArgumentException('Password minimal 6 karakter.');
        if ($this->findByNim($nim))               throw new InvalidArgumentException('NIM sudah terdaftar.');

        $st = $this->db->prepare('INSERT INTO users (nim, nama, password) VALUES (?, ?, ?)');
        $st->execute([$nim, trim($nama), password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function attempt(string $nim, string $password): ?array
    {
        $u = $this->findByNim($nim);
        return ($u && password_verify($password, $u['password'])) ? $u : null;
    }
}
