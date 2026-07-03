<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$email = trim($_POST['email'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$adminLogin = isset($_POST['admin_login']);

if ($email === '' || $password === '') {
    set_flash('error', 'Email dan password wajib diisi.');
    redirect('login.php');
}

$stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Email atau password tidak sesuai.');
    redirect('login.php');
}

if ($adminLogin && $user['role'] !== 'admin') {
    set_flash('error', 'Akun ini bukan akun admin.');
    redirect('login.php');
}

if ($user['status'] !== 'aktif') {
    set_flash('error', 'Akun Anda sedang nonaktif.');
    redirect('login.php');
}

$_SESSION['user_id'] = (int) $user['id'];
set_flash('success', 'Selamat datang, ' . $user['name'] . '.');
log_activity((int) $user['id'], 'Login', 'Masuk ke sistem SIPUS');

redirect($user['role'] === 'admin' ? 'admin/index.php' : 'anggota/catalog.php');
