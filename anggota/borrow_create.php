<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('anggota/catalog.php');
}

$bookId = (int) ($_POST['book_id'] ?? 0);
$borrowDate = $_POST['borrow_date'] ?? '';
$dueDate = $_POST['due_date'] ?? '';
$purpose = trim($_POST['purpose'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if (!$bookId || !$borrowDate || !$dueDate || $purpose === '' || $dueDate < $borrowDate) {
    set_flash('error', 'Form peminjaman belum valid.');
    redirect('anggota/borrow_form.php?book_id=' . $bookId);
}

$stmt = db()->prepare('SELECT stock, title FROM books WHERE id = ?');
$stmt->execute([$bookId]);
$book = $stmt->fetch();
if (!$book || (int) $book['stock'] < 1) {
    set_flash('error', 'Stok buku tidak tersedia.');
    redirect('anggota/catalog.php');
}

$insert = db()->prepare('INSERT INTO borrowings (user_id, book_id, borrow_date, due_date, purpose, notes, status) VALUES (?, ?, ?, ?, ?, ?, "pending")');
$insert->execute([$user['id'], $bookId, $borrowDate, $dueDate, $purpose, $notes]);
log_activity((int) $user['id'], 'Peminjaman Buku', 'Pengajuan buku ' . $book['title'], 'Pending');
set_flash('success', 'Pengajuan peminjaman berhasil dikirim.');
redirect('anggota/borrowings.php');
