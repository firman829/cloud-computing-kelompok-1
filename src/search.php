<?php require __DIR__ . '/config.php'; ?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  .search-wrapper { max-width: 680px; margin: 1rem auto; }
  .search-box {
    background: white;
    border-radius: 16px;
    padding: 1.5rem 2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
    margin-bottom: 1.5rem;
  }
  .search-box h2 { font-size: 1.3rem; margin-bottom: 1rem; color: #1f2937; }
  .search-form {
    display: flex;
    gap: 8px;
  }
  .search-form input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: inherit;
    background: #f9fafb;
  }
  .search-form input:focus {
    outline: none;
    border-color: #14b8a6;
    background: white;
  }
  .search-form button {
    padding: 10px 22px;
    background: #0f766e;
    color: white;
    border: none;
    border-radius: 24px;
    font-weight: 700;
    cursor: pointer;
  }
  .search-form button:hover { background: #0d9488; }
  .search-result {
    background: white;
    border-radius: 14px;
    padding: 1.2rem 1.5rem;
    margin-bottom: 0.8rem;
    border: 1px solid #e6efee;
  }
  .search-result h3 { font-size: 1.05rem; margin-bottom: 0.3rem; }
  .search-result h3 a { color: #1f2937; }
  .search-result h3 a:hover { color: #0f766e; }
  .search-result .excerpt { color: #64748b; font-size: 0.9rem; }
  .search-info { color: #94a3b8; font-size: 0.9rem; margin-bottom: 1rem; }
</style>

<div class="search-wrapper">
  <div class="search-box">
    <h2>🔍 Cari Postingan</h2>
    <form method="GET" class="search-form">
      <input type="text" name="q" placeholder="Ketik kata kunci..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      <button type="submit">Cari</button>
    </form>
  </div>

  <?php if (isset($_GET['q']) && $_GET['q'] !== ''): ?>
    <?php
    $q = $_GET['q'];
    // Prepared statement dengan LIKE CONCAT untuk mencegah SQL Injection
    $stmt = $db->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.title LIKE CONCAT('%', ?, '%') OR posts.body LIKE CONCAT('%', ?, '%') ORDER BY posts.created_at DESC");
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $results = $stmt->get_result();
    ?>

    <p class="search-info">Hasil pencarian untuk: <strong><?= htmlspecialchars($q) ?></strong></p>

    <?php if ($results && $results->num_rows > 0): ?>
      <?php while ($r = $results->fetch_assoc()): ?>
        <div class="search-result">
          <h3><a href="post.php?id=<?= $r['id'] ?>"><?= htmlspecialchars($r['title']) ?></a></h3>
          <p class="excerpt"><?= htmlspecialchars(mb_substr($r['body'], 0, 150)) ?>...</p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="search-info">Tidak ada hasil untuk "<?= htmlspecialchars($q) ?>"</p>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>