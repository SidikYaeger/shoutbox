<?php
/**
 * identity.php - Identitas node mahasiswa (default: m4).
 * Prioritas: OS/Container Env -> file .env lokal -> nilai default node m4.
 */

declare(strict_types=1);

if (!function_exists('load_identity_env')) {
    function load_identity_env(string $path): array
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

$identityEnv = load_identity_env(__DIR__ . '/.env');
$resolveIdentity = static function (string $key, string $default) use ($identityEnv): string {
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
    if (isset($identityEnv[$key]) && trim($identityEnv[$key]) !== '') {
        return trim($identityEnv[$key]);
    }
    return $default;
};

if (!defined('MEMBER_ROUTE')) {
    define('MEMBER_ROUTE', $resolveIdentity('MEMBER_ROUTE', 'm4'));
}
if (!defined('MEMBER_NAMA')) {
    define('MEMBER_NAMA', $resolveIdentity('MEMBER_NAMA', 'Muhammad Fazil Ataurrahman'));
}
if (!defined('MEMBER_NIM')) {
    define('MEMBER_NIM', $resolveIdentity('MEMBER_NIM', '103012400247'));
}
