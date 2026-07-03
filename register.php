<?php
require_once __DIR__ . '/config/database.php';

if ($user = current_user()) {
    redirect($user['role'] === 'admin' ? 'admin/index.php' : 'anggota/catalog.php');
}

$pageTitle = 'Daftar';
$bodyClass = 'auth-page';
require __DIR__ . '/includes/header.php';
?>
<header class="auth-header">
  <a class="brand" href="<?= e(url('login.php')) ?>">
    <img src="<?= e(asset('img/Logo sipus.png')) ?>" alt="Logo SIPUS">
    <strong>SIPUS - Perpustakaan Surabaya</strong>
  </a>
  <div class="auth-switch">
    <a href="<?= e(url('login.php')) ?>">Login</a>
    <a class="active" href="<?= e(url('register.php')) ?>">Daftar</a>
  </div>
</header>

<main class="auth-main">
  <form class="auth-card js-validate" action="<?= e(url('auth/register.php')) ?>" method="post">
    <label>Nama Lengkap
      <input type="text" name="name" placeholder="Masukkan nama lengkap" required minlength="3">
    </label>
    <label>Email
      <input type="email" name="email" placeholder="Masukkan email aktif" required>
    </label>
    <label>Nomor Telepon
      <input type="tel" name="phone" placeholder="Contoh: 081234567890" required>
    </label>
    <label>Password
      <input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
    </label>
    <button class="btn btn-accent" type="submit">Daftar Sekarang</button>
    <p class="auth-note">Sudah punya akun? <a href="<?= e(url('login.php')) ?>">Login</a></p>
  </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
