<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$bookId = (int) ($_GET['book_id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$bookId]);
$book = $stmt->fetch();
if (!$book || (int) $book['stock'] < 1) {
    set_flash('error', 'Buku tidak tersedia untuk dipinjam.');
    redirect('anggota/catalog.php');
}

$active = 'borrowings';
$pageTitle = 'Isi Form Peminjaman';
$title = 'Isi Form Peminjaman';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="form-layout">
      <div class="summary-card">
        <img src="<?= e(asset('img/' . $book['cover'])) ?>" alt="<?= e($book['title']) ?>">
        <h2><?= e($book['title']) ?></h2>
        <p><?= e($book['author']) ?></p>
      </div>
      <form class="panel form-panel js-validate" action="<?= e(url('anggota/borrow_create.php')) ?>" method="post">
        <input type="hidden" name="book_id" value="<?= e((string) $book['id']) ?>">
        <label>Tanggal Pinjam
          <input type="date" name="borrow_date" value="<?= e(date('Y-m-d')) ?>" required>
        </label>
        <label>Tanggal Kembali
          <input type="date" name="due_date" value="<?= e(date('Y-m-d', strtotime('+7 days'))) ?>" required>
        </label>
        <label>Tujuan Peminjaman
          <input type="text" name="purpose" placeholder="Contoh: bacaan pribadi, referensi tugas" required>
        </label>
        <label>Catatan
          <textarea name="notes" rows="4" placeholder="Opsional"></textarea>
        </label>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Ajukan Peminjaman</button>
      </form>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
