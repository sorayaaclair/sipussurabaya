<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'profile';
$pageTitle = 'Logout';
$title = 'Logout';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="logout-panel panel">
      <i class="fa-solid fa-right-from-bracket"></i>
      <h2>Apakah Anda yakin ingin logout?</h2>
      <p>Sesi admin akan ditutup dan Anda kembali ke halaman login.</p>
      <div class="actions-row">
        <a class="btn btn-ghost" href="<?= e(url('admin/index.php')) ?>">Batal</a>
        <a class="btn btn-primary" href="<?= e(url('auth/logout.php')) ?>">Logout</a>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
