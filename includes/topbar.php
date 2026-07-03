<?php $title = $title ?? $pageTitle ?? 'SIPUS'; ?>
<header class="app-topbar">
  <button class="icon-btn mobile-menu" type="button" data-sidebar-open aria-label="Buka menu">
    <i class="fa-solid fa-bars"></i>
  </button>
  <a class="icon-btn back-btn" href="javascript:history.back()" aria-label="Kembali">
    <i class="fa-solid fa-arrow-left"></i>
  </a>
  <h1><?= e($title) ?></h1>
  <div class="user-chip">
    <span><?= e($user['name'] ?? 'User') ?></span>
    <div class="avatar"><?= e(strtoupper(substr($user['name'] ?? 'S', 0, 1))) ?></div>
  </div>
</header>
