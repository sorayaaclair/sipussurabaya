<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'dashboard';
$pageTitle = 'Laporan & Dashboard Admin';
$title = 'Laporan & Dashboard Admin';

$stats = [
    'borrowings' => (int) db()->query('SELECT COUNT(*) FROM borrowings')->fetchColumn(),
    'stock' => (int) db()->query('SELECT COALESCE(SUM(stock), 0) FROM books')->fetchColumn(),
    'fines' => (float) db()->query('SELECT COALESCE(SUM(amount), 0) FROM fines')->fetchColumn(),
    'members' => (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'anggota' AND status = 'aktif'")->fetchColumn(),
];
$topBooks = db()->query('SELECT * FROM books ORDER BY total_stock - stock DESC, title ASC LIMIT 10')->fetchAll();
$activities = db()->query('SELECT al.*, u.member_code FROM activity_logs al LEFT JOIN users u ON u.id = al.user_id ORDER BY al.created_at DESC LIMIT 8')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="top-books">
      <h2>TOP 10 BOOKS</h2>
      <div>
        <?php foreach ($topBooks as $book): ?>
          <img src="<?= e(asset('img/' . $book['cover'])) ?>" alt="<?= e($book['title']) ?>">
        <?php endforeach; ?>
      </div>
    </section>

    <section class="stat-grid">
      <article class="stat-card dark"><span>Total Peminjaman</span><strong><?= e(number_format($stats['borrowings'], 0, ',', '.')) ?></strong></article>
      <article class="stat-card"><span>Total Stok</span><strong><?= e(number_format($stats['stock'], 0, ',', '.')) ?></strong></article>
      <article class="stat-card dark"><span>Total Denda Tercatat</span><strong><?= e(rupiah($stats['fines'])) ?></strong></article>
      <article class="stat-card"><span>Anggota Aktif</span><strong><?= e(number_format($stats['members'], 0, ',', '.')) ?></strong></article>
    </section>

    <section class="panel stats-panel">
      <div class="table-toolbar">
        <h2>Statistik Terkini</h2>
        <select aria-label="Filter statistik"><option>Juli 2026</option><option>2026</option></select>
      </div>
      <div class="mini-stat-grid">
        <div class="mini-stat"><span>Buku Dipinjam</span><strong>15</strong></div>
        <div class="mini-stat dark"><span>Buku Dikembalikan</span><strong>09</strong></div>
        <div class="mini-stat"><span>Denda Tercatat</span><strong>Rp. 4000</strong></div>
        <div class="mini-stat dark"><span>Stok Buku</span><strong><?= e(number_format($stats['stock'], 0, ',', '.')) ?></strong></div>
      </div>
      <div class="chart-grid">
        <div><h3>Distribusi Kategori Buku</h3><canvas id="categoryChart" data-chart="category"></canvas></div>
        <div><h3>Diagram Peminjaman</h3><canvas id="borrowChart" data-chart="borrow"></canvas></div>
      </div>
    </section>

    <section class="panel tan-panel">
      <div class="table-toolbar">
        <h2>Aktivitas Terkini</h2>
        <div class="toolbar-actions">
          <select><option>Cari Berdasarkan Tanggal</option></select>
          <select><option>Cari berdasarkan Jenis Aktivitas</option></select>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No</th><th>Tanggal</th><th>Jenis Aktivitas</th><th>Rincian</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($activities as $i => $activity): ?>
              <tr>
                <td><?= e((string) ($i + 1)) ?></td>
                <td><?= e(date('d M Y', strtotime($activity['created_at']))) ?></td>
                <td><?= e($activity['activity_type']) ?></td>
                <td><?= e($activity['description']) ?></td>
                <td><span class="status"><?= e($activity['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="pagination"><span>Previous</span><strong>1</strong><span>2</span><span>...</span><span>Next</span></div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
