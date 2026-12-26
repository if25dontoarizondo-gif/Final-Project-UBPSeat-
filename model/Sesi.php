<?php
namespace Models;

use InvalidArgumentException;

/** Satu sesi = kelas + tanggal + jam. */
class Sesi
{
    public function __construct(
        public readonly int $kelasId,
        public readonly string $tanggal,
        public readonly string $jam
    ) {}

    public function getKey(): string
    {
        return "{$this->kelasId}|{$this->tanggal}|{$this->jam}";
    }

    public function sudahLewat(): bool
    {
        return strtotime("{$this->tanggal} {$this->jam}") <= time();
    }

    public function validasi(): void
    {
        $c = cfg();
        if (!(new Kelas())->find($this->kelasId)) throw new InvalidArgumentException('Kelas tidak ditemukan.');
        if (!in_array($this->jam, $c['jam'], true)) throw new InvalidArgumentException('Jam tidak valid.');

        $t = strtotime($this->tanggal);
        $awal = strtotime(date('Y-m-d'));
        $akhir = strtotime('+' . ($c['hari'] - 1) . ' day', $awal);
        if (!$t || $t < $awal || $t > $akhir) throw new InvalidArgumentException('Tanggal tidak valid.');
        if ($this->sudahLewat()) throw new InvalidArgumentException('Sesi ini sudah lewat.');
    }
}
