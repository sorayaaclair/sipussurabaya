<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'books';
$pageTitle = 'Kelola Buku';
$title = 'Kelola Buku';
$search = trim($_GET['q'] ?? '');
$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE b.title LIKE ? OR b.author LIKE ? OR c.name LIKE ?';
    $keyword = '%' . $search . '%';
    $params = [$keyword, $keyword, $keyword];
}
$stmt = db()->prepare("SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON c.id = b.category_id $where ORDER BY b.created_at DESC");
$stmt->execute($params);
$books = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="panel">
      <div class="table-toolbar">
        <form class="inline-search" method="get">
          <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari judul, penulis, atau genre">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-search"></i></button>
        </form>
        <a class="btn btn-primary" href="<?= e(url('admin/book_form.php')) ?>"><i class="fa-solid fa-plus"></i> Tambah Buku</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Cover</th><th>Judul</th><th>Penulis</th><th>Genre</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($books as $book): ?>
              <tr>
                <td><img class="table-cover" src="<?= e(asset('img/' . $book['cover'])) ?>" alt="<?= e($book['title']) ?>"></td>
                <td><?= e($book['title']) ?></td>
                <td><?= e($book['author']) ?></td>
                <td><?= e($book['category_name']) ?></td>
                <td><?= e($book['stock'] . '/' . $book['total_stock']) ?></td>
                <td><span class="status"><?= e($book['status']) ?></span></td>
                <td class="table-actions">
                  <a class="icon-btn" href="<?= e(url('admin/book_form.php?id=' . $book['id'])) ?>" aria-label="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= e(url('admin/book_delete.php')) ?>" method="post" data-confirm="Hapus buku ini?">
                    <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">
                    <button class="icon-btn danger" type="submit" aria-label="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
