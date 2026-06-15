<?php
// Fix Path Traversal Vulnerability
$file = $_GET['file'] ?? '';

if ($file === '') {
    die('Parameter file tidak ditemukan.');
}

$base = realpath(__DIR__ . '/uploads');
$path = realpath($base . '/' . basename($file));

if ($path && strpos($path, $base) === 0 && file_exists($path)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    readfile($path);
} else {
    die('File tidak ditemukan.');
}
?>