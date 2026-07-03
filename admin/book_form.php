<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_GET['id'] ?? 0);
$book = ['id' => 0, 'category_id' => '', 'title' => '', 'author' => '', 'publisher' => '', 'year' => date('Y'), 'isbn' => '', 'description' => '', 'cover' => 'buku.png', 'stock' => 0, 'total_stock' => 0];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $book = $stmt->fetch() ?: $book;
}
$categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$covers = array_map('basename', glob(__DIR__ . '/../assets/img/*.png'));

$active = 'books';
$pageTitle = $id ? 'Edit Buku' : 'Tambah Buku';
$title = $pageTitle;
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <form class="panel form-panel wide-form js-validate" action="<?= e(url('admin/book_save.php')) ?>" method="post">
      <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">
      <div class="form-grid">
        <label>Judul Buku<input name="title" value="<?= e($book['title']) ?>" required></label>
        <label>Penulis<input name="author" value="<?= e($book['author']) ?>" required></label>
        <label>Penerbit<input name="publisher" value="<?= e($book['publisher']) ?>"></label>
        <label>Tahun<input type="number" name="year" value="<?= e((string) $book['year']) ?>" min="1900" max="2100"></label>
        <label>ISBN<input name="isbn" value="<?= e($book['isbn']) ?>"></label>
        <label>Genre
          <select name="category_id" required>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e((string) $cat['id']) ?>" <?= (int) $book['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Stok Saat Ini<input type="number" name="stock" value="<?= e((string) $book['stock']) ?>" min="0" required></label>
        <label>Total Stok<input type="number" name="total_stock" value="<?= e((string) $book['total_stock']) ?>" min="0" required></label>
        <label>Cover
          <select name="cover" required>
            <?php foreach ($covers as $cover): ?>
              <option value="<?= e($cover) ?>" <?= $book['cover'] === $cover ? 'selected' : '' ?>><?= e($cover) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <label>Deskripsi<textarea name="description" rows="5" required><?= e($book['description']) ?></textarea></label>
      <div class="actions-row">
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i> Simpan Buku</button>
        <a class="btn btn-ghost" href="<?= e(url('admin/books.php')) ?>">Batal</a>
      </div>
    </form>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
