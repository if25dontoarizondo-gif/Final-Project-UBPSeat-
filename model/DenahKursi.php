<?php
namespace Models;


class DenahKursi
{
    /** @return array<string, string[]> contoh: ['A' => ['A1',...,'A7'], ...] */
    public static function semua(): array
    {
        $c = cfg();
        $denah = [];
        foreach ($c['baris'] as $b) {
            for ($n = 1; $n <= $c['kolom']; $n++) $denah[$b][] = $b . $n;
        }
        return $denah;
    }

    public static function total(): int
    {
        return count(cfg('baris')) * cfg('kolom');
    }

    public static function valid(string $kode): bool
    {
        foreach (self::semua() as $baris) if (in_array($kode, $baris, true)) return true;
        return false;
    }
}
