<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$borrowingId = (int) ($_POST['borrowing_id'] ?? 0);
$returnDate = $_POST['return_date'] ?? date('Y-m-d');
$note = trim($_POST['condition_note'] ?? '');

if (!$borrowingId || $note === '') {
    set_flash('error', 'Form pengembalian belum valid.');
    redirect('anggota/borrowings.php');
}

$stmt = db()->prepare('SELECT br.*, b.title FROM borrowings br JOIN books b ON b.id = br.book_id WHERE br.id = ? AND br.user_id = ?');
$stmt->execute([$borrowingId, $user['id']]);
$borrowing = $stmt->fetch();
if (!$borrowing) {
    set_flash('error', 'Data peminjaman tidak ditemukan.');
    redirect('anggota/borrowings.php');
}

$insert = db()->prepare('INSERT INTO returns (borrowing_id, return_date, condition_note, status) VALUES (?, ?, ?, "pending")');
$insert->execute([$borrowingId, $returnDate, $note]);
$update = db()->prepare('UPDATE borrowings SET status = "menunggu" WHERE id = ?');
$update->execute([$borrowingId]);
log_activity((int) $user['id'], 'Pengembalian Buku', 'Pengajuan pengembalian buku ' . $borrowing['title'], 'Menunggu');
set_flash('success', 'Pengajuan pengembalian dikirim.');
redirect('anggota/borrowings.php?status=menunggu');
