<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'borrowings';
$pageTitle = 'Pengajuan Peminjaman';
$title = 'Pengajuan Peminjaman';
$status = $_GET['status'] ?? '';
$params = [];
$where = '';
if ($status !== '') {
    $where = 'WHERE br.status = ?';
    $params[] = $status;
}
$stmt = db()->prepare("
    SELECT br.*, b.title, b.cover, u.name, u.member_code
    FROM borrowings br
    JOIN books b ON b.id = br.book_id
    JOIN users u ON u.id = br.user_id
    $where
    ORDER BY br.created_at DESC
");
$stmt->execute($params);
$items = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="panel">
      <div class="table-toolbar">
        <h2>Daftar Pengajuan Peminjaman</h2>
        <div class="tabs compact-tabs">
          <a class="<?= $status === '' ? 'active' : '' ?>" href="<?= e(url('admin/borrowings.php')) ?>">Semua</a>
          <a class="<?= $status === 'pending' ? 'active' : '' ?>" href="<?= e(url('admin/borrowings.php?status=pending')) ?>">Pending</a>
          <a class="<?= $status === 'disetujui' ? 'active' : '' ?>" href="<?= e(url('admin/borrowings.php?status=disetujui')) ?>">Disetujui</a>
          <a class="<?= $status === 'ditolak' ? 'active' : '' ?>" href="<?= e(url('admin/borrowings.php?status=ditolak')) ?>">Ditolak</a>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Buku</th><th>Anggota</th><th>Tanggal</th><th>Tujuan</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td class="book-mini"><img src="<?= e(asset('img/' . $item['cover'])) ?>" alt="<?= e($item['title']) ?>"><span><?= e($item['title']) ?></span></td>
                <td><?= e($item['name']) ?><br><small><?= e($item['member_code']) ?></small></td>
                <td><?= e(date('d M Y', strtotime($item['borrow_date']))) ?><br><small>s.d. <?= e(date('d M Y', strtotime($item['due_date']))) ?></small></td>
                <td><?= e($item['purpose']) ?></td>
                <td><span class="status status-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></td>
                <td class="table-actions">
                  <?php if ($item['status'] === 'pending'): ?>
                    <form method="post" action="<?= e(url('admin/borrowing_action.php')) ?>">
                      <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                      <input type="hidden" name="action" value="approve">
                      <button class="icon-btn success" type="submit" aria-label="Setujui"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <form method="post" action="<?= e(url('admin/borrowing_action.php')) ?>">
                      <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                      <input type="hidden" name="action" value="reject">
                      <button class="icon-btn danger" type="submit" aria-label="Tolak"><i class="fa-solid fa-xmark"></i></button>
                    </form>
                  <?php else: ?>
                    <span class="muted">Selesai</span>
                  <?php endif; ?>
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
