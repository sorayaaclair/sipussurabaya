<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$data = [
    trim($_POST['category_id'] ?? ''),
    trim($_POST['title'] ?? ''),
    trim($_POST['author'] ?? ''),
    trim($_POST['publisher'] ?? ''),
    (int) ($_POST['year'] ?? date('Y')),
    trim($_POST['isbn'] ?? ''),
    trim($_POST['description'] ?? ''),
    trim($_POST['cover'] ?? 'buku.png'),
    max(0, (int) ($_POST['stock'] ?? 0)),
    max(0, (int) ($_POST['total_stock'] ?? 0)),
];

if ($data[1] === '' || $data[2] === '') {
    set_flash('error', 'Judul dan penulis wajib diisi.');
    redirect('admin/book_form.php' . ($id ? '?id=' . $id : ''));
}

if ($id) {
    $stmt = db()->prepare('UPDATE books SET category_id=?, title=?, author=?, publisher=?, year=?, isbn=?, description=?, cover=?, stock=?, total_stock=?, status=IF(? > 0, "tersedia", "habis") WHERE id=?');
    $params = $data;
    $params[] = $data[8];
    $params[] = $id;
    $stmt->execute($params);
    set_flash('success', 'Data buku berhasil diperbarui.');
} else {
    $stmt = db()->prepare('INSERT INTO books (category_id, title, author, publisher, year, isbn, description, cover, stock, total_stock, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, IF(? > 0, "tersedia", "habis"))');
    $params = $data;
    $params[] = $data[8];
    $stmt->execute($params);
    set_flash('success', 'Buku baru berhasil ditambahkan.');
}
log_activity((int) $user['id'], 'Kelola Buku', ($id ? 'Edit buku ' : 'Tambah buku ') . $data[1]);
redirect('admin/books.php');
