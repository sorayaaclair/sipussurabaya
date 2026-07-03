<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('DELETE FROM books WHERE id = ?');
    $stmt->execute([$id]);
    log_activity((int) $user['id'], 'Kelola Buku', 'Menghapus data buku');
    set_flash('success', 'Buku berhasil dihapus.');
}
redirect('admin/books.php');
