<?php require __DIR__ . '/config.php'; ?>
<?php
// Casting (int) untuk mencegah SQL Injection
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    die('ID postingan tidak valid.');
}

// Prepared statement untuk SELECT post
$stmt = $db->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    die('Postingan tidak ditemukan.');
}
$post = $res->fetch_assoc();

// Proses komentar dengan prepared statement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $comment = $_POST['comment'];
    $uid = $_SESSION['user_id'];
    
    $stmt = $db->prepare("INSERT INTO comments (post_id, user_id, body) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id, $uid, $comment);
    $stmt->execute();
    header("Location: post.php?id=$id");
    exit;
}

// Prepared statement untuk SELECT comments
$stmt = $db->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = ? ORDER BY comments.created_at ASC");
$stmt->bind_param("i", $id);
$stmt->execute();
$comments = $stmt->get_result();
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  .post-detail {
    background: white;
    border-radius: 16px;
    padding: 2rem 2.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
    margin-bottom: 1.5rem;
  }
  .post-detail h1 {
    font-size: 1.8rem;
    color: #1f2937;
    margin-bottom: 0.5rem;
    line-height: 1.3;
  }
  .post-detail .meta {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .post-detail .meta .author { color: #0f766e; font-weight: 600; }
  .post-detail .body {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #334155;
  }
  .post-attachment {
    margin-top: 1.5rem;
    padding: 12px 16px;
    background: #f0fdfa;
    border-radius: 8px;
    border: 1px solid #ccfbf1;
  }
  .post-attachment a { font-weight: 600; }
  .post-actions {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #f1f5f9;
  }
  .btn-delete {
    padding: 6px 14px;
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 20px;
    font-size: 0.85rem;
    text-decoration: none;
    font-weight: 500;
  }
  .btn-delete:hover { background: #fecaca; text-decoration: none; }
  .comments-section {
    background: white;
    border-radius: 16px;
    padding: 1.5rem 2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
  }
  .comments-section h3 {
    font-size: 1.1rem;
    margin-bottom: 1rem;
    color: #1f2937;
  }
  .comment-item {
    padding: 12px 0;
    border-bottom: 1px solid #f1f5f9;
  }
  .comment-item:last-child { border-bottom: none; }
  .comment-author {
    font-weight: 700;
    color: #0f766e;
    font-size: 0.9rem;
  }
  .comment-date {
    color: #94a3b8;
    font-size: 0.8rem;
    margin-left: 8px;
  }
  .comment-body {
    margin-top: 4px;
    color: #475569;
    font-size: 0.95rem;
  }
  .comment-form { margin-top: 1rem; }
  .comment-form textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.95rem;
    min-height: 80px;
    resize: vertical;
    background: #f9fafb;
  }
  .comment-form textarea:focus {
    outline: none;
    border-color: #14b8a6;
    background: white;
  }
  .btn-comment {
    margin-top: 8px;
    padding: 8px 22px;
    background: #0f766e;
    color: white;
    border: none;
    border-radius: 24px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
  }
  .btn-comment:hover { background: #0d9488; }
  .login-prompt {
    color: #94a3b8;
    font-size: 0.9rem;
    margin-top: 1rem;
  }
</style>

<article class="post-detail">
  <h1><?= htmlspecialchars($post['title']) ?></h1>
  <div class="meta">
    <span class="author"><?= htmlspecialchars($post['username']) ?></span> · <?= htmlspecialchars(date('d M Y, H:i', strtotime($post['created_at']))) ?>
  </div>
  <div class="body"><?= nl2br(htmlspecialchars($post['body'])) ?></div>

  <?php if ($post['filename']): ?>
    <div class="post-attachment">
      📎 Lampiran: <a href="download.php?file=<?= urlencode($post['filename']) ?>"><?= htmlspecialchars($post['filename']) ?></a>
    </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <div class="post-actions">
      <a href="delete.php?id=<?= $post['id'] ?>" class="btn-delete">🗑️ Hapus Post</a>
    </div>
  <?php endif; ?>
</article>

<section class="comments-section">
  <h3>💬 Komentar (<?= $comments ? $comments->num_rows : 0 ?>)</h3>

  <?php if ($comments && $comments->num_rows > 0): ?>
    <?php while ($c = $comments->fetch_assoc()): ?>
      <div class="comment-item">
        <span class="comment-author"><?= htmlspecialchars($c['username']) ?></span>
        <span class="comment-date"><?= htmlspecialchars(date('d M Y, H:i', strtotime($c['created_at']))) ?></span>
        <div class="comment-body"><?= nl2br(htmlspecialchars($c['body'])) ?></div>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['user_id'])): ?>
    <form method="POST" class="comment-form">
      <textarea name="comment" placeholder="Tulis komentar..." required></textarea>
      <button type="submit" class="btn-comment">Kirim Komentar</button>
    </form>
  <?php else: ?>
    <p class="login-prompt"><a href="login.php">Login</a> dulu untuk berkomentar.</p>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>