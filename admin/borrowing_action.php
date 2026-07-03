<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

$stmt = db()->prepare('SELECT br.*, b.title FROM borrowings br JOIN books b ON b.id = br.book_id WHERE br.id = ?');
$stmt->execute([$id]);
$borrowing = $stmt->fetch();
if (!$borrowing) {
    set_flash('error', 'Pengajuan tidak ditemukan.');
    redirect('admin/borrowings.php');
}

if ($action === 'approve') {
    db()->beginTransaction();
    try {
        $update = db()->prepare('UPDATE borrowings SET status = "disetujui", approved_by = ?, approved_at = NOW() WHERE id = ?');
        $update->execute([$user['id'], $id]);
        $stock = db()->prepare('UPDATE books SET stock = GREATEST(stock - 1, 0), status = IF(GREATEST(stock - 1, 0) > 0, "tersedia", "habis") WHERE id = ?');
        $stock->execute([$borrowing['book_id']]);
        db()->commit();
        set_flash('success', 'Peminjaman disetujui.');
        log_activity((int) $borrowing['user_id'], 'Peminjaman Buku', 'Buku ' . $borrowing['title'], 'Sukses');
    } catch (Throwable $e) {
        db()->rollBack();
        set_flash('error', 'Gagal menyetujui peminjaman.');
    }
} elseif ($action === 'reject') {
    $update = db()->prepare('UPDATE borrowings SET status = "ditolak", approved_by = ?, approved_at = NOW() WHERE id = ?');
    $update->execute([$user['id'], $id]);
    set_flash('success', 'Peminjaman ditolak.');
    log_activity((int) $borrowing['user_id'], 'Peminjaman Buku', 'Buku ' . $borrowing['title'], 'Ditolak');
}

redirect('admin/borrowings.php');
