<?php
namespace Core;

use InvalidArgumentException;

class Upload
{
    private const MAX = 2 * 1024 * 1024; // 2 MB
    private const TIPE = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function gambar(array $file): ?string
    {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($err === UPLOAD_ERR_NO_FILE) return null;
        if ($err !== UPLOAD_ERR_OK)       throw new InvalidArgumentException('Gagal mengunggah file.');
        if ($file['size'] > self::MAX)    throw new InvalidArgumentException('Ukuran gambar maksimal 2 MB.');

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = self::TIPE[$mime] ?? throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WEBP.');

        $dir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $nama))
            throw new InvalidArgumentException('Tidak dapat menyimpan file.');
        return $nama;
    }

    public static function hapus(?string $nama): void
    {
        if ($nama && preg_match('/^[a-f0-9]{16}\.(jpg|png|webp)$/', $nama)) {
            @unlink(dirname(__DIR__) . '/uploads/' . $nama);
        }
    }
}