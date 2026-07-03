<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('register.php');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($name === '' || $email === '' || $phone === '' || strlen($password) < 6) {
    set_flash('error', 'Lengkapi form pendaftaran dengan benar.');
    redirect('register.php');
}

$stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    set_flash('error', 'Email sudah terdaftar.');
    redirect('register.php');
}

$memberCode = 'A' . random_int(2000, 9999);
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = db()->prepare('INSERT INTO users (member_code, name, email, password, role, phone) VALUES (?, ?, ?, ?, "anggota", ?)');
$stmt->execute([$memberCode, $name, $email, $hash, $phone]);
$userId = (int) db()->lastInsertId();
log_activity($userId, 'Pendaftaran Anggota', 'No. Anggota: ' . $memberCode, 'Berhasil');

$_SESSION['user_id'] = $userId;
set_flash('success', 'Akun berhasil dibuat.');
redirect('anggota/catalog.php');
