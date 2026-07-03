<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('
    SELECT b.*, c.name AS category_name, f.id AS favorite_id
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    LEFT JOIN favorites f ON f.book_id = b.id AND f.user_id = ?
    WHERE b.id = ?
');
$stmt->execute([$user['id'], $id]);
$book = $stmt->fetch();
if (!$book) {
    set_flash('error', 'Buku tidak ditemukan.');
    redirect('anggota/catalog.php');
}

$active = 'catalog';
$pageTitle = 'Rincian Buku';
$title = 'Rincian Buku';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="detail-layout">
      <div class="detail-cover">
        <img src="<?= e(asset('img/' . $book['cover'])) ?>" alt="<?= e($book['title']) ?>">
      </div>
      <div class="detail-content">
        <span class="pill"><?= e($book['category_name']) ?></span>
        <h2><?= e($book['title']) ?></h2>
        <p class="lead"><?= e($book['author']) ?></p>
        <p><?= e($book['description']) ?></p>
        <dl class="meta-grid">
          <div><dt>Penerbit</dt><dd><?= e($book['publisher']) ?></dd></div>
          <div><dt>Tahun</dt><dd><?= e((string) $book['year']) ?></dd></div>
          <div><dt>ISBN</dt><dd><?= e($book['isbn']) ?></dd></div>
          <div><dt>Stok</dt><dd><?= e((string) $book['stock']) ?> dari <?= e((string) $book['total_stock']) ?></dd></div>
        </dl>
        <div class="actions-row">
          <a class="btn btn-primary" href="<?= e(url('anggota/borrow_form.php?book_id=' . $book['id'])) ?>">
            <i class="fa-solid fa-file-pen"></i> Pinjam Buku
          </a>
          <form action="<?= e(url('anggota/favorite.php')) ?>" method="post">
            <input type="hidden" name="book_id" value="<?= e((string) $book['id']) ?>">
            <button class="btn btn-ghost" type="submit">
              <i class="<?= $book['favorite_id'] ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
              <?= $book['favorite_id'] ? 'Hapus Favorit' : 'Tambah Favorit' ?>
            </button>
          </form>
        </div>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
