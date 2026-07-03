<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('admin');

$id = (int) ($_GET['id'] ?? 0);
$member = ['id' => 0, 'member_code' => 'A' . random_int(2000, 9999), 'name' => '', 'email' => '', 'phone' => '', 'address' => '', 'status' => 'aktif'];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND role = "anggota"');
    $stmt->execute([$id]);
    $member = $stmt->fetch() ?: $member;
}

$active = 'members';
$pageTitle = $id ? 'Edit Anggota' : 'Tambah Anggota';
$title = $pageTitle;
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <form class="panel form-panel wide-form js-validate" action="<?= e(url('admin/member_save.php')) ?>" method="post">
      <input type="hidden" name="id" value="<?= e((string) $member['id']) ?>">
      <div class="form-grid">
        <label>No. Anggota<input name="member_code" value="<?= e($member['member_code']) ?>" required></label>
        <label>Nama<input name="name" value="<?= e($member['name']) ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= e($member['email']) ?>" required></label>
        <label>Telepon<input name="phone" value="<?= e($member['phone']) ?>"></label>
        <label>Password <?= $id ? '(kosongkan jika tidak diganti)' : '' ?><input type="password" name="password" <?= $id ? '' : 'required minlength="6"' ?>></label>
        <label>Status
          <select name="status">
            <option value="aktif" <?= $member['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= $member['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
          </select>
        </label>
      </div>
      <label>Alamat<textarea name="address" rows="4"><?= e($member['address']) ?></textarea></label>
      <div class="actions-row">
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i> Simpan Anggota</button>
        <a class="btn btn-ghost" href="<?= e(url('admin/members.php')) ?>">Batal</a>
      </div>
    </form>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
