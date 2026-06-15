<?php require __DIR__ . '/config.php'; ?>

<?php
// AUTH CHECK - Hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses ditolak.');
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>System Monitor</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Courier New', monospace; background: #0f172a; color: #e2e8f0; padding: 2rem; }
    h1 { color: #22d3ee; margin-bottom: 1rem; font-size: 1.4rem; }
    h2 { color: #f59e0b; margin: 1.5rem 0 0.5rem; font-size: 1.1rem; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    th { background: #1e293b; padding: 8px 12px; text-align: left; color: #94a3b8; font-size: 0.8rem; border: 1px solid #334155; }
    td { padding: 8px 12px; border: 1px solid #334155; font-size: 0.85rem; }
    tr:hover { background: #1e293b; }
    .danger { color: #f87171; }
    .btn-del {
      padding: 3px 10px;
      background: #991b1b;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 0.8rem;
      text-decoration: none;
    }
    .btn-del:hover { background: #dc2626; }
  </style>
</head>
<body>
  <h1>⚡ System Monitor Panel</h1>
  <p style="color:#64748b; margin-bottom:1rem;">Restricted Access - Admin Only</p>

  <?php
  // FIX SQL Injection pada DELETE - menggunakan prepared statement
  if (isset($_GET['del_user'])) {
      $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
      $stmt->bind_param("i", $_GET['del_user']);
      $stmt->execute();
  }
  if (isset($_GET['del_post'])) {
      $stmt = $db->prepare("DELETE FROM comments WHERE post_id = ?");
      $stmt->bind_param("i", $_GET['del_post']);
      $stmt->execute();
      $stmt2 = $db->prepare("DELETE FROM posts WHERE id = ?");
      $stmt2->bind_param("i", $_GET['del_post']);
      $stmt2->execute();
  }
  if (isset($_GET['del_comment'])) {
      $stmt = $db->prepare("DELETE FROM comments WHERE id = ?");
      $stmt->bind_param("i", $_GET['del_comment']);
      $stmt->execute();
  }
  ?>

  <h2>👥 ALL USERS (passwords hidden)</h2>
  <table>
    <tr><th>ID</th><th>Username</th><th class="danger">Password</th><th>Role</th><th>Created</th><th>Action</th></tr>
    <?php
    $users = $db->query("SELECT * FROM users");
    while ($u = $users->fetch_assoc()):
    ?>
    <tr>
      <td><?= htmlspecialchars($u['id']) ?></td>
      <td><?= htmlspecialchars($u['username']) ?></td>
      <td class="danger">••••••••</td>
      <td><?= htmlspecialchars($u['role']) ?></td>
      <td><?= htmlspecialchars($u['created_at']) ?></td>
      <td><a href="?del_user=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('Hapus user?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h2>ALL POSTS</h2>
  <table>
    <tr><th>ID</th><th>User ID</th><th>Title</th><th>File</th><th>Created</th><th>Action</th></tr>
    <?php
    $posts = $db->query("SELECT * FROM posts");
    while ($p = $posts->fetch_assoc()):
    ?>
    <tr>
      <td><?= htmlspecialchars($p['id']) ?></td>
      <td><?= htmlspecialchars($p['user_id']) ?></td>
      <td><?= htmlspecialchars($p['title']) ?></td>
      <td><?= htmlspecialchars($p['filename']) ?></td>
      <td><?= htmlspecialchars($p['created_at']) ?></td>
      <td><a href="?del_post=<?= $p['id'] ?>" class="btn-del" onclick="return confirm('Hapus post?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h2>ALL COMMENTS</h2>
  <table>
    <tr><th>ID</th><th>Post ID</th><th>User ID</th><th>Body</th><th>Created</th><th>Action</th></tr>
    <?php
    $comments = $db->query("SELECT * FROM comments");
    while ($c = $comments->fetch_assoc()):
    ?>
    <tr>
      <td><?= htmlspecialchars($c['id']) ?></td>
      <td><?= htmlspecialchars($c['post_id']) ?></td>
      <td><?= htmlspecialchars($c['user_id']) ?></td>
      <td><?= htmlspecialchars(mb_substr($c['body'], 0, 80)) ?></td>
      <td><?= htmlspecialchars($c['created_at']) ?></td>
      <td><a href="?del_comment=<?= $c['id'] ?>" class="btn-del" onclick="return confirm('Hapus?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h2>SERVER INFO</h2>
  <table>
    <tr><td>PHP Version</td><td><?= htmlspecialchars(phpversion()) ?></td></tr>
    <tr><td>Server</td><td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE']) ?></td></tr>
    <tr><td>Document Root</td><td><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT']) ?></td></tr>
  </table>
</body>
</html>