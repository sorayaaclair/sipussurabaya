<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$active = 'members';
$pageTitle = 'Kelola Anggota';
$title = 'Kelola Anggota';
$search = trim($_GET['q'] ?? '');
$where = "WHERE role = 'anggota'";
$params = [];
if ($search !== '') {
    $where .= ' AND (name LIKE ? OR email LIKE ? OR member_code LIKE ?)';
    $keyword = '%' . $search . '%';
    $params = [$keyword, $keyword, $keyword];
}
$stmt = db()->prepare("SELECT * FROM users $where ORDER BY created_at DESC");
$stmt->execute($params);
$members = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="panel">
      <div class="table-toolbar">
        <form class="inline-search" method="get">
          <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari anggota">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-search"></i></button>
        </form>
        <a class="btn btn-primary" href="<?= e(url('admin/member_form.php')) ?>"><i class="fa-solid fa-user-plus"></i> Tambah Anggota</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No. Anggota</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($members as $member): ?>
              <tr>
                <td><?= e($member['member_code']) ?></td>
                <td><?= e($member['name']) ?></td>
                <td><?= e($member['email']) ?></td>
                <td><?= e($member['phone']) ?></td>
                <td><span class="status"><?= e($member['status']) ?></span></td>
                <td class="table-actions">
                  <a class="icon-btn" href="<?= e(url('admin/member_form.php?id=' . $member['id'])) ?>"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= e(url('admin/member_delete.php')) ?>" method="post" data-confirm="Hapus anggota ini?">
                    <input type="hidden" name="id" value="<?= e((string) $member['id']) ?>">
                    <button class="icon-btn danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                  </form>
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
