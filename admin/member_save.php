<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$memberCode = trim($_POST['member_code'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$status = $_POST['status'] === 'nonaktif' ? 'nonaktif' : 'aktif';
$password = (string) ($_POST['password'] ?? '');

if ($memberCode === '' || $name === '' || $email === '') {
    set_flash('error', 'Data anggota wajib dilengkapi.');
    redirect('admin/member_form.php' . ($id ? '?id=' . $id : ''));
}

if ($id) {
    if ($password !== '') {
        $stmt = db()->prepare('UPDATE users SET member_code=?, name=?, email=?, phone=?, address=?, status=?, password=? WHERE id=? AND role="anggota"');
        $stmt->execute([$memberCode, $name, $email, $phone, $address, $status, password_hash($password, PASSWORD_DEFAULT), $id]);
    } else {
        $stmt = db()->prepare('UPDATE users SET member_code=?, name=?, email=?, phone=?, address=?, status=? WHERE id=? AND role="anggota"');
        $stmt->execute([$memberCode, $name, $email, $phone, $address, $status, $id]);
    }
    set_flash('success', 'Anggota berhasil diperbarui.');
} else {
    $stmt = db()->prepare('INSERT INTO users (member_code, name, email, password, role, phone, address, status) VALUES (?, ?, ?, ?, "anggota", ?, ?, ?)');
    $stmt->execute([$memberCode, $name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address, $status]);
    set_flash('success', 'Anggota baru berhasil ditambahkan.');
}
log_activity((int) $user['id'], 'Kelola Anggota', ($id ? 'Edit anggota ' : 'Tambah anggota ') . $memberCode);
redirect('admin/members.php');
