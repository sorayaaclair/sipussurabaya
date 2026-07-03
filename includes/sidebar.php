<?php
$role = $role ?? ($user['role'] ?? 'anggota');
$menus = $role === 'admin'
    ? [
        ['dashboard', 'admin/index.php', 'fa-house', 'Laporan & Dashboard'],
        ['books', 'admin/books.php', 'fa-book', 'Kelola Buku'],
        ['members', 'admin/members.php', 'fa-users', 'Kelola Anggota'],
        ['borrowings', 'admin/borrowings.php', 'fa-file-circle-plus', 'Pengajuan Peminjaman'],
        ['returns', 'admin/returns.php', 'fa-file-import', 'Pengajuan Pengembalian'],
        ['profile', 'admin/profile.php', 'fa-user', 'Profil Saya'],
    ]
    : [
        ['home', 'anggota/index.php', 'fa-house', 'Beranda'],
        ['catalog', 'anggota/catalog.php', 'fa-book-open', 'Katalog Buku'],
        ['borrowings', 'anggota/borrowings.php', 'fa-cube', 'Peminjaman'],
        ['history', 'anggota/history.php', 'fa-box-archive', 'Riwayat'],
        ['profile', 'anggota/profile.php', 'fa-user', 'Profil Saya'],
    ];
?>
<aside class="sidebar" data-sidebar>
  <button class="sidebar-close" type="button" data-sidebar-close aria-label="Tutup menu">
    <i class="fa-solid fa-arrow-left"></i>
  </button>
  <nav class="side-nav">
    <?php foreach ($menus as [$key, $href, $icon, $label]): ?>
      <a class="<?= $active === $key ? 'active' : '' ?>" href="<?= e(url($href)) ?>">
        <i class="fa-solid <?= e($icon) ?>"></i>
        <span><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
</aside>
