<?php require __DIR__ . '/config.php';
$id = $_GET['id'] ?? 0;
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses ditolak. Hanya admin yang bisa menghapus postingan.');
}

$db->query("DELETE FROM comments WHERE post_id = $id");
$db->query("DELETE FROM posts WHERE id = $id");
header('Location: index.php');
exit;
