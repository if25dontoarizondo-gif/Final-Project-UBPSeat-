<?php
namespace Models;

use Core\Model;
use Core\Upload;
use InvalidArgumentException;

class Kelas extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM kelas ORDER BY nama')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM kelas WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function simpan(string $nama, string $info, ?string $gambar, ?int $id = null): void
    {
        $nama = trim($nama); $info = trim($info);
        if (strlen($nama) < 2 || strlen($info) < 3) throw new InvalidArgumentException('Nama dan info kelas wajib diisi.');

        if ($id) {
            $lama = $this->find($id);
            if (!$lama) throw new InvalidArgumentException('Kelas tidak ditemukan.');
            if ($gambar) {
                Upload::hapus($lama['gambar']);
                $st = $this->db->prepare('UPDATE kelas SET nama=?, info=?, gambar=? WHERE id=?');
                $st->execute([$nama, $info, $gambar, $id]);
            } else {
                $st = $this->db->prepare('UPDATE kelas SET nama=?, info=? WHERE id=?');
                $st->execute([$nama, $info, $id]);
            }
            return;
        }
        $st = $this->db->prepare('INSERT INTO kelas (nama, info, kapasitas, gambar) VALUES (?,?,?,?)');
        $st->execute([$nama, $info, DenahKursi::total(), $gambar]);
    }

    public function hapus(int $id): void
    {
        if ($k = $this->find($id)) {
            Upload::hapus($k['gambar']);
            $this->db->prepare('DELETE FROM kelas WHERE id = ?')->execute([$id]);
        }
    }
}
