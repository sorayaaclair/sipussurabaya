<?php
require_once __DIR__ . '/../config/database.php';

if ($user = current_user()) {
    log_activity((int) $user['id'], 'Logout', 'Keluar dari sistem SIPUS');
}

$_SESSION = [];
session_destroy();
session_start();
set_flash('success', 'Anda berhasil logout.');
redirect('login.php');
