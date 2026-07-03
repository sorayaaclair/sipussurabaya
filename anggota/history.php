<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

$active = 'history';
$pageTitle = 'Riwayat Transaksi';
$title = 'Riwayat Transaksi';
$stmt = db()->prepare('
    SELECT al.*
    FROM activity_logs al
    WHERE al.user_id = ?
    ORDER BY al.created_at DESC
');
$stmt->execute([$user['id']]);
$logs = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="panel">
      <div class="table-toolbar">
        <h2>Aktivitas Saya</h2>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No</th><th>Tanggal</th><th>Jenis Aktivitas</th><th>Rincian</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($logs as $i => $log): ?>
              <tr>
                <td><?= e((string) ($i + 1)) ?></td>
                <td><?= e(date('d M Y', strtotime($log['created_at']))) ?></td>
                <td><?= e($log['activity_type']) ?></td>
                <td><?= e($log['description']) ?></td>
                <td><span class="status"><?= e($log['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
