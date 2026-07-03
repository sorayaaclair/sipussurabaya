<?php
require_once __DIR__ . '/config/database.php';

if ($user = current_user()) {
    redirect($user['role'] === 'admin' ? 'admin/index.php' : 'anggota/catalog.php');
}

$pageTitle = 'Login';
$bodyClass = 'auth-page';
require __DIR__ . '/includes/header.php';
?>
<header class="auth-header">
  <a class="brand" href="<?= e(url('login.php')) ?>">
    <img src="<?= e(asset('img/Logo sipus.png')) ?>" alt="Logo SIPUS">
    <strong>SIPUS - Perpustakaan Surabaya</strong>
  </a>
  <div class="auth-switch">
    <a class="active" href="<?= e(url('login.php')) ?>">Login</a>
    <a href="<?= e(url('register.php')) ?>">Daftar</a>
  </div>
</header>

<main class="auth-main">
  <form class="auth-card js-validate" action="<?= e(url('auth/login.php')) ?>" method="post">
    <label>Email
      <input type="email" name="email" placeholder="Masukkan email anda" required>
    </label>
    <label>Password
      <input type="password" name="password" placeholder="Masukkan password anda" required minlength="6">
    </label>
    <button class="btn btn-accent" type="submit">Login</button>
    <div class="auth-links">
      <a href="#">Lupa password?</a>
      <a href="<?= e(url('register.php')) ?>">Belum Punya Akun? Daftar Sekarang</a>
    </div>
    <div class="divider"><span>atau</span></div>
    <button class="btn btn-accent-outline" type="submit" name="admin_login" value="1">Login Sebagai Admin</button>
  </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
