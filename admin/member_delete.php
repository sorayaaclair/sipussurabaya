<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('DELETE FROM users WHERE id = ? AND role = "anggota"');
    $stmt->execute([$id]);
    log_activity((int) $user['id'], 'Kelola Anggota', 'Menghapus data anggota');
    set_flash('success', 'Anggota berhasil dihapus.');
}
redirect('admin/members.php');
