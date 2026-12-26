<?php

date_default_timezone_set('Asia/Jakarta');

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
    require_once __DIR__ . '/includes/functions.php';
    spl_autoload_register(function (string $class) {
        $map = ['Core\\' => __DIR__ . '/Core/', 'Models\\' => __DIR__ . '/Models/'];
        foreach ($map as $prefix => $dir) {
            if (str_starts_with($class, $prefix)) {
                $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
                if (is_file($file)) require $file;
            }
        }
    });
}
