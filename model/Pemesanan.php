<?php
namespace Models;

use Core\Model;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

class Pemesanan extends Model
{
    
    public function kursiTerisi(int $kelasId, string $tanggal, string $jam): array
    {
        $st = $this->db->prepare(
            'SELECT kode_kursi FROM pemesanan_kursi WHERE kelas_id = ? AND tanggal = ? AND jam = ?'
        );
        $st->execute([$kelasId, $tanggal, $jam]);
        return $st->fetchAll(\PDO::FETCH_COLUMN);
    }

    
    public function buat(int $userId, int $kelasId, string $tanggal, string $jam, array $kursi): string
    {
        $c = cfg();
        $kursi = array_values(array_unique($kursi));

        (new Sesi($kelasId, $tanggal, $jam))->validasi();
        if (count($kursi) < 1 || count($kursi) > $c['max_pilih'])
            throw new InvalidArgumentException("Pilih 1 sampai {$c['max_pilih']} kursi.");
        foreach ($kursi as $k) if (!DenahKursi::valid($k)) throw new InvalidArgumentException('Kode kursi tidak valid.');

        $kode = 'UBP-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare(
                'INSERT INTO pemesanan (kode_booking, user_id, kelas_id, tanggal, jam) VALUES (?,?,?,?,?)'
            );
            $st->execute([$kode, $userId, $kelasId, $tanggal, $jam]);
            $pid = (int)$this->db->lastInsertId();

            // UNIQUE(kelas_id, tanggal, jam, kode_kursi) mencegah pemesanan ganda
            $ins = $this->db->prepare(
                'INSERT INTO pemesanan_kursi (pemesanan_id, kelas_id, tanggal, jam, kode_kursi) VALUES (?,?,?,?,?)'
            );
            foreach ($kursi as $k) $ins->execute([$pid, $kelasId, $tanggal, $jam, $k]);

            $this->db->commit();
            return $kode;
        } catch (PDOException $e) {
            $this->db->rollBack();
            if ($e->getCode() === '23000') throw new RuntimeException('Ada kursi yang baru saja dipesan orang lain. Silakan pilih ulang.');
            throw $e;
        }
    }

    public function riwayat(int $userId): array
    {
        $st = $this->db->prepare(
            "SELECT p.id, p.kode_booking, p.tanggal, p.jam, k.nama AS kelas, k.info,
                    GROUP_CONCAT(pk.kode_kursi ORDER BY pk.kode_kursi SEPARATOR ', ') AS kursi
             FROM pemesanan p
             JOIN kelas k ON k.id = p.kelas_id
             JOIN pemesanan_kursi pk ON pk.pemesanan_id = p.id
             WHERE p.user_id = ?
             GROUP BY p.id ORDER BY p.tanggal DESC, p.jam DESC"
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    
    public function batal(int $id, int $userId): bool
    {
        $st = $this->db->prepare('SELECT tanggal, jam FROM pemesanan WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        $p = $st->fetch();
        if (!$p || strtotime("{$p['tanggal']} {$p['jam']}") <= time()) return false;

        $del = $this->db->prepare('DELETE FROM pemesanan WHERE id = ? AND user_id = ?'); 
        return $del->execute([$id, $userId]);
    }
}
