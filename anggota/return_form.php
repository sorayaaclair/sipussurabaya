<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('
    SELECT br.*, b.title, b.cover
    FROM borrowings br
    JOIN books b ON b.id = br.book_id
    WHERE br.id = ? AND br.user_id = ? AND br.status IN ("disetujui", "terkonfirmasi")
');
$stmt->execute([$id, $user['id']]);
$borrowing = $stmt->fetch();
if (!$borrowing) {
    set_flash('error', 'Data peminjaman tidak ditemukan.');
    redirect('anggota/borrowings.php');
}

$active = 'borrowings';
$pageTitle = 'Pengembalian';
$title = 'Pengembalian';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="form-layout">
      <div class="summary-card">
        <img src="<?= e(asset('img/' . $borrowing['cover'])) ?>" alt="<?= e($borrowing['title']) ?>">
        <h2><?= e($borrowing['title']) ?></h2>
        <p>Jatuh tempo <?= e(date('d M Y', strtotime($borrowing['due_date']))) ?></p>
      </div>
      <form class="panel form-panel js-validate" action="<?= e(url('anggota/return_create.php')) ?>" method="post">
        <input type="hidden" name="borrowing_id" value="<?= e((string) $borrowing['id']) ?>">
        <label>Tanggal Pengembalian
          <input type="date" name="return_date" value="<?= e(date('Y-m-d')) ?>" required>
        </label>
        <label>Kondisi Buku
          <textarea name="condition_note" rows="4" placeholder="Contoh: buku baik, tidak ada halaman rusak" required></textarea>
        </label>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-check"></i> Ajukan Pengembalian</button>
      </form>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
