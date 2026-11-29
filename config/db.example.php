<?php
/**
 * config/db.example.php - Resolver & template konfigurasi database.
 * Membaca dari OS/Container Environment (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS),
 * lalu file .env di root/config, lalu fallback default lokal.
 * Salin menjadi config/db.php jika ingin mengatur kredensial terpisah secara manual.
 */

declare(strict_types=1);

if (!function_exists('load_db_env_file')) {
    function load_db_env_file(string $path): array
    {
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }
        $vars = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#') {
                continue;
            }
            $parts = explode('=', $trimmed, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $val = trim($parts[1]);
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                }
                $vars[$key] = $val;
            }
        }
        return $vars;
    }
}

$envVars = load_db_env_file(dirname(__DIR__) . '/.env');
if (empty($envVars)) {
    $envVars = load_db_env_file(__DIR__ . '/.env');
}

$resolveDbVar = static function (string $key, string $default) use ($envVars): string {
    $envVal = getenv($key);
    if ($envVal !== false && trim($envVal) !== '') {
        return trim($envVal);
    }
    if (isset($_ENV[$key]) && trim((string) $_ENV[$key]) !== '') {
        return trim((string) $_ENV[$key]);
    }
    if (isset($_SERVER[$key]) && trim((string) $_SERVER[$key]) !== '') {
        return trim((string) $_SERVER[$key]);
    }
    if (isset($envVars[$key]) && trim($envVars[$key]) !== '') {
        return trim($envVars[$key]);
    }
    return $default;
};

return [
    'host' => $resolveDbVar('DB_HOST', '127.0.0.1'),
    'port' => $resolveDbVar('DB_PORT', '3306'),
    'name' => $resolveDbVar('DB_NAME', 'kelompok_db'),
    'user' => $resolveDbVar('DB_USER', 'app_local'),
    'pass' => $resolveDbVar('DB_PASS', 'password_lokal'),
];
