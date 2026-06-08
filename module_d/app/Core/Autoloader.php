<?php
/**
 * Autoloader PSR-4 — Chemins absolus XAMPP Windows
 */
spl_autoload_register(function (string $class): void {
    // Remonte depuis app/Core/ jusqu'à module_d/app/
    $appDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..');

    $map = [
        'Core\\'        => $appDir . DIRECTORY_SEPARATOR . 'Core'        . DIRECTORY_SEPARATOR,
        'Controllers\\' => $appDir . DIRECTORY_SEPARATOR . 'Controllers' . DIRECTORY_SEPARATOR,
        'Models\\'      => $appDir . DIRECTORY_SEPARATOR . 'Models'      . DIRECTORY_SEPARATOR,
    ];

    foreach ($map as $prefix => $dir) {
        if (strncmp($class, $prefix, strlen($prefix)) === 0) {
            $relative = substr($class, strlen($prefix));
            $file     = $dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }
});
