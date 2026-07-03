<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name === '') {
        set_flash('error', 'Nama wajib diisi.');
    } else {
        $stmt = db()->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?');
        $stmt->execute([$name, $phone, $address, $user['id']]);
        set_flash('success', 'Profil berhasil diperbarui.');
    }
    redirect('anggota/profile.php');
}

$active = 'profile';
$pageTitle = 'Profil Saya';
$title = 'Profil Saya';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-shell">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="app-main">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="profile-layout">
      <div class="profile-card panel">
        <div class="avatar avatar-large"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></div>
        <h2><?= e($user['name']) ?></h2>
        <p><?= e($user['member_code']) ?></p>
        <span class="pill">Anggota Aktif</span>
      </div>
      <form class="panel form-panel js-validate" method="post">
        <label>Nama
          <input type="text" name="name" value="<?= e($user['name']) ?>" required>
        </label>
        <label>Email
          <input type="email" value="<?= e($user['email']) ?>" disabled>
        </label>
        <label>Telepon
          <input type="tel" name="phone" value="<?= e($user['phone']) ?>">
        </label>
        <label>Alamat
          <textarea name="address" rows="4"><?= e($user['address']) ?></textarea>
        </label>
        <div class="actions-row">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-save"></i> Simpan Profil</button>
          <button class="btn btn-ghost" type="button" data-confirm-open="logout-modal"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </div>
      </form>
    </section>
  </main>
</div>
<div class="modal" id="logout-modal" aria-hidden="true">
  <div class="modal-card">
    <h2>Logout dari SIPUS?</h2>
    <p>Sesi Anda akan ditutup dan kembali ke halaman login.</p>
    <div class="actions-row">
      <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
      <a class="btn btn-primary" href="<?= e(url('auth/logout.php')) ?>">Logout</a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
