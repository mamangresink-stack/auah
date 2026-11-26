<?php
/**
 * LOGOUT.PHP — Menghapus Session Login Siswa / Admin Utama
 */
require_once __DIR__ . '/config/database.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
