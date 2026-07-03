<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

const DB_HOST = 'localhost';
const DB_NAME = 'sipus_db';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    if (strpos($base, '/admin') !== false || strpos($base, '/anggota') !== false || strpos($base, '/auth') !== false) {
        $base = dirname($base);
    }

    return ($base === '/' ? '' : $base) . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }

    return $user;
}

function require_role(string $role): array
{
    $user = require_login();
    if ($user['role'] !== $role) {
        set_flash('error', 'Akses tidak tersedia untuk role akun Anda.');
        redirect('index.php');
    }

    return $user;
}

function log_activity(?int $userId, string $type, string $description, string $status = 'Sukses'): void
{
    $stmt = db()->prepare('INSERT INTO activity_logs (user_id, activity_type, description, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $type, $description, $status]);
}

function status_label(string $status): string
{
    $labels = [
        'pending' => 'Pending',
        'menunggu' => 'Menunggu Konfirmasi',
        'disetujui' => 'Disetujui',
        'terkonfirmasi' => 'Terkonfirmasi',
        'dikembalikan' => 'Dikembalikan',
        'ditolak' => 'Ditolak',
    ];

    return $labels[$status] ?? ucwords(str_replace('_', ' ', $status));
}

function rupiah($amount): string
{
    return 'Rp. ' . number_format((float) $amount, 0, ',', '.');
}
