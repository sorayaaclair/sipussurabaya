<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$stmt = db()->prepare('
    SELECT r.*, br.book_id, br.user_id, br.due_date, b.title
    FROM returns r
    JOIN borrowings br ON br.id = r.borrowing_id
    JOIN books b ON b.id = br.book_id
    WHERE r.id = ?
');
$stmt->execute([$id]);
$return = $stmt->fetch();
if (!$return) {
    set_flash('error', 'Pengajuan pengembalian tidak ditemukan.');
    redirect('admin/returns.php');
}

if ($action === 'confirm') {
    db()->beginTransaction();
    try {
        $updateReturn = db()->prepare('UPDATE returns SET status = "terkonfirmasi", confirmed_by = ?, confirmed_at = NOW() WHERE id = ?');
        $updateReturn->execute([$user['id'], $id]);
        $updateBorrowing = db()->prepare('UPDATE borrowings SET status = "dikembalikan" WHERE id = ?');
        $updateBorrowing->execute([$return['borrowing_id']]);
        $updateBook = db()->prepare('UPDATE books SET stock = stock + 1, status = "tersedia" WHERE id = ?');
        $updateBook->execute([$return['book_id']]);

        $lateDays = max(0, (strtotime($return['return_date']) - strtotime($return['due_date'])) / 86400);
        $fine = (int) $lateDays * 2000;
        if ($fine > 0) {
            $insertFine = db()->prepare('INSERT INTO fines (borrowing_id, user_id, amount, reason) VALUES (?, ?, ?, ?)');
            $insertFine->execute([$return['borrowing_id'], $return['user_id'], $fine, 'Terlambat ' . (int) $lateDays . ' hari']);
        }

        db()->commit();
        set_flash('success', 'Pengembalian dikonfirmasi.');
        log_activity((int) $return['user_id'], 'Pengembalian Buku', 'Buku ' . $return['title'], $fine > 0 ? 'Terlambat' : 'Tepat Waktu');
    } catch (Throwable $e) {
        db()->rollBack();
        set_flash('error', 'Gagal mengonfirmasi pengembalian.');
    }
} elseif ($action === 'reject') {
    $update = db()->prepare('UPDATE returns SET status = "ditolak", confirmed_by = ?, confirmed_at = NOW() WHERE id = ?');
    $update->execute([$user['id'], $id]);
    set_flash('success', 'Pengembalian ditolak.');
}

redirect('admin/returns.php');
