<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'returns';
$pageTitle = 'Pengajuan Pengembalian';
$title = 'Pengajuan Pengembalian';
$stmt = db()->query('
    SELECT r.*, br.due_date, br.book_id, br.user_id, b.title, b.cover, u.name, u.member_code
    FROM returns r
    JOIN borrowings br ON br.id = r.borrowing_id
    JOIN books b ON b.id = br.book_id
    JOIN users u ON u.id = br.user_id
    ORDER BY r.created_at DESC
');
$items = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="panel">
      <div class="table-toolbar"><h2>Daftar Pengajuan Pengembalian</h2></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Buku</th><th>Anggota</th><th>Tanggal Kembali</th><th>Keterlambatan</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <?php
                $lateDays = max(0, (strtotime($item['return_date']) - strtotime($item['due_date'])) / 86400);
                $fine = (int) $lateDays * 2000;
              ?>
              <tr>
                <td class="book-mini"><img src="<?= e(asset('img/' . $item['cover'])) ?>" alt="<?= e($item['title']) ?>"><span><?= e($item['title']) ?></span></td>
                <td><?= e($item['name']) ?><br><small><?= e($item['member_code']) ?></small></td>
                <td><?= e(date('d M Y', strtotime($item['return_date']))) ?></td>
                <td><?= e((string) $lateDays) ?> hari<br><small><?= e(rupiah($fine)) ?></small></td>
                <td><span class="status status-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span></td>
                <td class="table-actions">
                  <?php if ($item['status'] === 'pending'): ?>
                    <form method="post" action="<?= e(url('admin/return_action.php')) ?>">
                      <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                      <input type="hidden" name="action" value="confirm">
                      <button class="icon-btn success" type="submit" aria-label="Konfirmasi"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <form method="post" action="<?= e(url('admin/return_action.php')) ?>">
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
