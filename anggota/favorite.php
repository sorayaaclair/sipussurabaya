<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$bookId = (int) ($_POST['book_id'] ?? 0);
if ($bookId < 1) {
    redirect('anggota/catalog.php');
}

$stmt = db()->prepare('SELECT id FROM favorites WHERE user_id = ? AND book_id = ?');
$stmt->execute([$user['id'], $bookId]);
if ($favorite = $stmt->fetch()) {
    $delete = db()->prepare('DELETE FROM favorites WHERE id = ?');
    $delete->execute([$favorite['id']]);
    set_flash('success', 'Buku dihapus dari favorit.');
} else {
    $insert = db()->prepare('INSERT INTO favorites (user_id, book_id) VALUES (?, ?)');
    $insert->execute([$user['id'], $bookId]);
    set_flash('success', 'Buku ditambahkan ke favorit.');
}

$fallback = url('anggota/catalog.php');
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? $fallback));
exit;
