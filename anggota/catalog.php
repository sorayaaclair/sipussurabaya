<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$active = 'catalog';
$pageTitle = 'Katalog Buku';
$title = 'Katalog Buku';
$search = trim($_GET['q'] ?? '');
$category = (int) ($_GET['category'] ?? 0);

$categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$params = [$user['id']];
$where = 'WHERE 1=1';
if ($search !== '') {
    $where .= ' AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)';
    $keyword = '%' . $search . '%';
    array_push($params, $keyword, $keyword, $keyword);
}
if ($category > 0) {
    $where .= ' AND b.category_id = ?';
    $params[] = $category;
}

$stmt = db()->prepare("
    SELECT b.*, c.name AS category_name, f.id AS favorite_id
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    LEFT JOIN favorites f ON f.book_id = b.id AND f.user_id = ?
    $where
    ORDER BY b.created_at DESC
");
$stmt->execute($params);
$books = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>

    <form class="search-bar" method="get">
      <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari buku berdasarkan judul, nama pengarang, atau deskripsi">
      <button type="submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>

    <section class="filter-panel">
      <div>
        <h2>Filter Pencarian Katalog</h2>
        <p>Ciptakan katalog sesuai dengan preferensi anda!</p>
      </div>
      <div class="segmented">
        <a class="<?= $category === 0 ? 'active' : '' ?>" href="<?= e(url('anggota/catalog.php')) ?>">Semua Genre</a>
        <?php foreach ($categories as $cat): ?>
          <a class="<?= $category === (int) $cat['id'] ? 'active' : '' ?>" href="<?= e(url('anggota/catalog.php?category=' . $cat['id'] . '&q=' . urlencode($search))) ?>"><?= e($cat['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (!$books): ?>
      <div class="empty-state">
        <i class="fa-solid fa-book-open-reader"></i>
        <h2>Buku tidak ditemukan</h2>
        <p>Coba kata kunci lain atau kosongkan filter genre.</p>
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
                <h3><a href="<?= e(url('anggota/book.php?id=' . $book['id'])) ?>"><?= e($book['title']) ?></a></h3>
                <p class="muted"><?= e($book['author']) ?></p>
                <p class="accent-text"><?= e($book['category_name']) ?> · Stok <?= e((string) $book['stock']) ?></p>
              </div>
              <form action="<?= e(url('anggota/favorite.php')) ?>" method="post">
                <input type="hidden" name="book_id" value="<?= e((string) $book['id']) ?>">
                <button class="heart-btn <?= $book['favorite_id'] ? 'active' : '' ?>" type="submit" aria-label="Favorit">
                  <i class="<?= $book['favorite_id'] ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                </button>
              </form>
            </div>
            <p class="synopsis"><?= e($book['description']) ?></p>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
