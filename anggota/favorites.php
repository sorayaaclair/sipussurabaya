<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$active = 'catalog';
$pageTitle = 'Buku Favorit';
$title = 'Buku Favorit';
$stmt = db()->prepare('
    SELECT b.*, c.name AS category_name, f.id AS favorite_id
    FROM favorites f
    JOIN books b ON b.id = f.book_id
    LEFT JOIN categories c ON c.id = b.category_id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
');
$stmt->execute([$user['id']]);
$books = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <div class="page-actions">
      <a class="btn btn-primary" href="<?= e(url('anggota/catalog.php')) ?>"><i class="fa-solid fa-book-open"></i> Lihat Katalog</a>
    </div>
    <?php if (!$books): ?>
      <div class="empty-state">
        <i class="fa-regular fa-heart"></i>
        <h2>Belum ada favorit</h2>
        <p>Tandai buku dari katalog agar mudah ditemukan lagi.</p>
      </div>
    <?php else: ?>
      <section class="book-grid">
        <?php foreach ($books as $book): ?>
          <article class="book-card">
            <a class="book-cover" href="<?= e(url('anggota/book.php?id=' . $book['id'])) ?>">
              <img src="<?= e(asset('img/' . $book['cover'])) ?>" alt="<?= e($book['title']) ?>">
            </a>
            <div class="book-card-body">
              <div>
                <h3><?= e($book['title']) ?></h3>
                <p class="muted"><?= e($book['author']) ?></p>
                <p class="accent-text"><?= e($book['category_name']) ?></p>
              </div>
              <form action="<?= e(url('anggota/favorite.php')) ?>" method="post">
                <input type="hidden" name="book_id" value="<?= e((string) $book['id']) ?>">
                <button class="heart-btn active" type="submit" aria-label="Hapus favorit"><i class="fa-solid fa-heart"></i></button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
