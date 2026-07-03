<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$active = 'borrowings';
$pageTitle = 'Peminjaman';
$title = 'Peminjaman';
$status = $_GET['status'] ?? '';
$params = [$user['id']];
$where = 'WHERE br.user_id = ?';
if ($status !== '') {
    $where .= ' AND br.status = ?';
    $params[] = $status;
}

$stmt = db()->prepare("
    SELECT br.*, b.title, b.author, b.cover
    FROM borrowings br
    JOIN books b ON b.id = br.book_id
    $where
    ORDER BY br.created_at DESC
");
$stmt->execute($params);
$borrowings = $stmt->fetchAll();
$tabs = ['', 'pending', 'menunggu', 'disetujui', 'terkonfirmasi', 'dikembalikan'];

require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <div class="tabs">
      <?php foreach ($tabs as $tab): ?>
        <a class="<?= $status === $tab ? 'active' : '' ?>" href="<?= e(url('anggota/borrowings.php' . ($tab ? '?status=' . $tab : ''))) ?>">
          <?= e($tab === '' ? 'Semua' : status_label($tab)) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if (!$borrowings): ?>
      <div class="empty-state"><i class="fa-solid fa-box-open"></i><h2>Belum ada transaksi</h2><p>Ajukan peminjaman dari katalog buku.</p></div>
    <?php else: ?>
      <section class="transaction-list">
        <?php foreach ($borrowings as $item): ?>
          <article class="transaction-card">
            <img src="<?= e(asset('img/' . $item['cover'])) ?>" alt="<?= e($item['title']) ?>">
            <div>
              <span class="status status-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span>
              <h2><?= e($item['title']) ?></h2>
              <p><?= e($item['author']) ?></p>
              <p class="muted">Pinjam <?= e(date('d M Y', strtotime($item['borrow_date']))) ?> · Kembali <?= e(date('d M Y', strtotime($item['due_date']))) ?></p>
            </div>
            <div class="card-actions">
              <?php if (in_array($item['status'], ['disetujui', 'terkonfirmasi'], true)): ?>
                <a class="btn btn-primary" href="<?= e(url('anggota/return_form.php?id=' . $item['id'])) ?>"><i class="fa-solid fa-rotate-left"></i> Pengembalian</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
