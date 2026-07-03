<?php
require_once __DIR__ . '/config/database.php';

$user = current_user();
if (!$user) {
    redirect('login.php');
}

redirect($user['role'] === 'admin' ? 'admin/index.php' : 'anggota/catalog.php');
