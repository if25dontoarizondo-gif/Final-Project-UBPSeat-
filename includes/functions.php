<?php
function cfg(?string $key = null)
{
    static $c = null;
    $c ??= require __DIR__ . '/../config/app.php';
    return $key ? $c[$key] : $c;
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

function tanggalIndo(string $iso, bool $panjang = false): string
{
    $hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($iso);
    $h = $panjang ? $hari[date('w', $t)] : substr($hari[date('w', $t)], 0, 3);
    return "$h, " . date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ($panjang ? ' ' . date('Y', $t) : '');
}
