<?php
declare(strict_types=1);

function load_env_file(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $parts = explode('=', $trimmed, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $key = trim($parts[0]);
        $val = trim($parts[1]);
        if (
            (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))
        ) {
            $val = substr($val, 1, -1);
        }
        if (getenv($key) === false) {
            putenv($key . '=' . $val);
            $_ENV[$key] = $val;
        }
    }
}

$projectRoot = dirname(__DIR__);
load_env_file($projectRoot . '/.env');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (empty($_SESSION['workspace_id']) || !is_string($_SESSION['workspace_id'])) {
    $_SESSION['workspace_id'] = bin2hex(random_bytes(16));
}

function workspace_id(): string
{
    return (string) $_SESSION['workspace_id'];
}

function h(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_consume(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($items) ? $items : [];
}

function set_old_form(string $key, array $data, array $errors): void
{
    $_SESSION['form_state'][$key] = [
        'data' => $data,
        'errors' => $errors,
    ];
}

function take_old_form(string $key): ?array
{
    if (!isset($_SESSION['form_state'][$key])) {
        return null;
    }
    $state = $_SESSION['form_state'][$key];
    unset($_SESSION['form_state'][$key]);
    return is_array($state) ? $state : null;
}

function redirect_303(string $url): never
{
    http_response_code(303);
    header('Location: ' . $url);
    exit;
}

function allowed_categories(): array
{
    return [
        'ProShake & Ready-to-Drink',
        'ProBite Corner High-Protein',
        'Plant-Based & Fiber Bowl',
    ];
}

function allowed_goals(): array
{
    return [
        'Muscle Gain / Bulking',
        'Lean Cut / Fat Loss',
        'Daily Maintenance',
    ];
}

function validate_menu_input(array $source): array
{
    $errors = [];
    $data = [];

    $stringFields = ['nama_menu', 'deskripsi', 'kategori', 'tujuan_diet', 'bahan_utama'];
    foreach ($stringFields as $field) {
        if (!array_key_exists($field, $source) || is_array($source[$field])) {
            $errors[$field] = 'Input tidak valid.';
            $data[$field] = '';
        } else {
            $data[$field] = trim((string) $source[$field]);
        }
    }

    foreach (['protein_gram', 'kalori_kkal'] as $numField) {
        if (!array_key_exists($numField, $source) || is_array($source[$numField])) {
            $errors[$numField] = 'Angka tidak valid.';
            $data[$numField] = '';
        } else {
            $data[$numField] = trim((string) $source[$numField]);
        }
    }

    if (!isset($errors['nama_menu'])) {
        $len = mb_strlen($data['nama_menu'], 'UTF-8');
        if ($len < 2 || $len > 64) {
            $errors['nama_menu'] = 'Nama menu harus terdiri dari 2 sampai 64 karakter.';
        }
    }

    if (!isset($errors['deskripsi'])) {
        $len = mb_strlen($data['deskripsi'], 'UTF-8');
        if ($len < 5 || $len > 255) {
            $errors['deskripsi'] = 'Deskripsi singkat harus terdiri dari 5 sampai 255 karakter.';
        }
    }

    if (!isset($errors['kategori']) && !in_array($data['kategori'], allowed_categories(), true)) {
        $errors['kategori'] = 'Pilih kategori menu yang tersedia.';
    }

    if (!isset($errors['tujuan_diet']) && !in_array($data['tujuan_diet'], allowed_goals(), true)) {
        $errors['tujuan_diet'] = 'Pilih tujuan nutrisi yang tersedia.';
    }

    if (!isset($errors['bahan_utama'])) {
        $len = mb_strlen($data['bahan_utama'], 'UTF-8');
        if ($len < 2 || $len > 64) {
            $errors['bahan_utama'] = 'Sumber bahan utama harus 2 sampai 64 karakter.';
        }
    }

    if (!isset($errors['protein_gram'])) {
        if (filter_var($data['protein_gram'], FILTER_VALIDATE_INT) === false) {
            $errors['protein_gram'] = 'Protein harus berupa bilangan bulat.';
        } else {
            $p = (int) $data['protein_gram'];
            if ($p < 1 || $p > 200) {
                $errors['protein_gram'] = 'Kandungan protein harus antara 1g sampai 200g.';
            } else {
                $data['protein_gram'] = (string) $p;
            }
        }
    }

    if (!isset($errors['kalori_kkal'])) {
        if (filter_var($data['kalori_kkal'], FILTER_VALIDATE_INT) === false) {
            $errors['kalori_kkal'] = 'Kalori harus berupa bilangan bulat.';
        } else {
            $k = (int) $data['kalori_kkal'];
            if ($k < 10 || $k > 3000) {
                $errors['kalori_kkal'] = 'Kalori harus antara 10 kkal sampai 3000 kkal.';
            } else {
                $data['kalori_kkal'] = (string) $k;
            }
        }
    }

    return [$data, $errors];
}
