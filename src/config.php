<?php
session_start();

$db_host = 'db';
$db_user = 'bloguser';
$db_pass = 'blogpass';
$db_name = 'blogdb';

$db = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($db->connect_error) {
    die('DB connection failed: ' . $db->connect_error);
}

// BLOK COOKIE TELAH DIHAPUS - Cookie tidak diperlukan untuk auth
// Tidak ada lagi setcookie() di sini
?>