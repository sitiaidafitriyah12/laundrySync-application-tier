<?php

date_default_timezone_set('Asia/Jakarta');

spl_autoload_register(function (string $class): void {
    $parts = explode('\\', $class);
    $fileName = array_pop($parts) . '.php';
    $dir = strtolower(implode('/', $parts));
    $path = __DIR__ . '/../app/' . ($dir ? $dir . '/' : '') . $fileName;

    if (file_exists($path)) {
        require_once $path;
    }
});

(new \Core\App())->run();