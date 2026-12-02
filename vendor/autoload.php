<?php

$baseDir = __DIR__ . '/firebase-php-0.10.2/src/';

spl_autoload_register(function ($class) use ($baseDir) {

    $file = $baseDir . str_replace('\\', '/', $class) . '.php';
die($file);
    if (file_exists($file)) {
        require $file;
    }
});
