<?php require __DIR__ . '/config.php'; ?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  body {
    background: radial-gradient(circle at top, #f1f5f9, #eaf2f8);
    font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
  }

  .hero {
    max-width: 900px;
    margin: 2.5rem auto 2rem;
    padding: 3rem 2rem;
    text-align: center;
    border-radius: 24px;
    background: linear-gradient(135deg, #0f766e, #14b8a6, #5eead4);
    color: white;
    box-shadow: 0 25px 60px rgba(20,184,166,0.25);
    position: relative;
    overflow: hidden;
  }

  .hero::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    top: -120px;
    right: -120px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
  }

  .hero h1 {
    font-size: 2.2rem;
    font-weight: 900;
    margin-bottom: 0.6rem;
    letter-spacing: -0.5px;
  }

  .hero p {
    font-size: 1rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
  }

  /* FEED CONTAINER */
  .posts-grid {
    max-width: 900px;
    margin: 0 auto 4rem;
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
    padding: 0 1rem;
  }

  /* CARD */
  .post-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 1.8rem 2rem;
    border: 1px solid rgba(226,232,240,0.7);
    box-shadow: 0 12px 30px rgba(15,23,42,0.08);
    transition: all 0.25s ease;
    position: relative;
  }

  .post-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 40px rgba(15,23,42,0.12);
  }

  .post-card h2 {
    font-size: 1.3rem;
    font-weight: 800;
    margin-bottom: 0.6rem;
    letter-spacing: -0.3px;
  }

  .post-card h2 a {
    color: #0f172a;
    text-decoration: none;
  }

  .post-card h2 a:hover {
    color: #0f766e;
  }

  /* META */
  .post-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 1rem;
  }

  .post-meta .author {
    color: #0f766e;
    font-weight: 700;
  }

  /* CONTENT */
  .post-excerpt {
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.7;
  }

  /* FOOTER ACTION */
  .post-footer {
    margin-top: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .post-footer a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    font-weight: 700;
    color: #0f766e;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 999px;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    transition: all 0.2s ease;
  }

  .post-footer a:hover {
    background: #d1fae5;
  }

  .post-attachment {
    font-size: 0.75rem;
    color: #475569;
    background: #f1f5f9;
    padding: 6px 10px;
    border-radius: 999px;
  }

  /* EMPTY STATE */
  .empty-state {
    max-width: 600px;
    margin: 3rem auto;
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    color: #64748b;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
  }

  .empty-state a {
    color: #0f766e;
    font-weight: 700;
  }
</style>
<div class="hero">
  <h1>🌱 blog GrowthSpace kelompok 1</h1>
  <p>Tempat berbagi cerita, tips, dan refleksi seputar pengembangan diri — tumbuh satu langkah setiap hari</p>
</div>

<?php
$query = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC";
$res = $db->query($query);
?>

<div class="posts-grid">
<?php if ($res && $res->num_rows > 0): ?>
  <?php while ($post = $res->fetch_assoc()): ?>
    <article class="post-card">
      <h2><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
      <div class="post-meta">
        <span class="author"><?= htmlspecialchars($post['username']) ?></span>
        <span>·</span>
        <span><?= htmlspecialchars(date('d M Y, H:i', strtotime($post['created_at']))) ?></span>
      </div>
      <p class="post-excerpt"><?= htmlspecialchars(mb_substr($post['body'], 0, 200)) ?>...</p>
      <div class="post-footer">
        <a href="post.php?id=<?= $post['id'] ?>">Baca selengkapnya →</a>
        <?php if ($post['filename']): ?>
          <span class="post-attachment">📎 <?= htmlspecialchars($post['filename']) ?></span>
        <?php endif; ?>
      </div>
    </article>
  <?php endwhile; ?>
<?php else: ?>
  <div class="empty-state">
    <p>Belum ada postingan. <a href="create.php">Tulis yang pertama!</a></p>
  </div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>