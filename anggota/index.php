<?php
require_once __DIR__ . '/../config/database.php';
$user = require_role('anggota');
redirect('anggota/catalog.php');
