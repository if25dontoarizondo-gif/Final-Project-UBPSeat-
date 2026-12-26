<?php
namespace Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nim' => $user['nim'], 'nama' => $user['nama'], 'role' => $user['role'] ?? 'mahasiswa'];
    }

    public static function user(): ?array
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function flash(string $type, string $msg): void
    {
        self::start();
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    public static function getFlash(): ?array
    {
        self::start();
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }

    public static function csrf(): string
    {
        self::start();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    }

    public static function cekCsrf(?string $token): bool
    {
        self::start();
        return $token !== null && hash_equals($_SESSION['csrf'] ?? '', $token);
    }
}
