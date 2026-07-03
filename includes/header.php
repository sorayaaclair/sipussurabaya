<?php
$pageTitle = $pageTitle ?? 'SIPUS';
$bodyClass = $bodyClass ?? '';
$active = $active ?? '';
$user = $user ?? current_user();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - SIPUS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
<?php if ($flash = get_flash()): ?>
  <div class="toast toast-<?= e($flash['type']) ?>" data-toast>
    <i class="fa-solid <?= $flash['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
    <span><?= e($flash['message']) ?></span>
    <button type="button" aria-label="Tutup notifikasi" data-close-toast><i class="fa-solid fa-xmark"></i></button>
  </div>
<?php endif; ?>
