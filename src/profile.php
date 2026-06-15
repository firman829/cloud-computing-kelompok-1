<?php require __DIR__ . '/config.php'; ?>
<?php
// Casting (int) untuk mencegah SQL Injection
$id = $_SESSION['user_id'];

// Prepared statement untuk SELECT user
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    die('User tidak ditemukan.');
}
$user = $res->fetch_assoc();

// Prepared statement untuk hitung post
$stmt2 = $db->prepare("SELECT COUNT(*) as total FROM posts WHERE user_id = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$post_count = $stmt2->get_result()->fetch_assoc()['total'];
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  body {
  background: radial-gradient(circle at top, #e6fffb, #f8fafc, #eef2f7);
  font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
}

.profile-wrapper {
  max-width: 760px;
  margin: 4rem auto;
  padding: 0 1rem;
}

/* MAIN CARD */
.profile-card {
  background: rgba(255,255,255,0.85);
  backdrop-filter: blur(16px);
  border: 1px solid rgba(226,232,240,0.7);
  border-radius: 28px;
  padding: 2.8rem;
  box-shadow: 0 30px 80px rgba(15,23,42,0.10);
  position: relative;
  overflow: hidden;
}

/* decorative glow */
.profile-card::before {
  content: "";
  position: absolute;
  top: -120px;
  right: -120px;
  width: 240px;
  height: 240px;
  background: radial-gradient(circle, rgba(20,184,166,0.25), transparent 70%);
}

/* HEADER */
.profile-header {
  display: flex;
  align-items: center;
  gap: 18px;
  margin-bottom: 2.2rem;
}

.profile-avatar {
  width: 72px;
  height: 72px;
  border-radius: 22px;
  display: grid;
  place-items: center;
  font-size: 2rem;
  background: linear-gradient(135deg, #ccfbf1, #d1fae5);
  box-shadow: 0 10px 30px rgba(20,184,166,0.2);
}

.profile-name {
  font-size: 1.8rem;
  font-weight: 900;
  color: #0f172a;
  letter-spacing: -0.5px;
}

.profile-role {
  display: inline-block;
  margin-top: 6px;
  font-size: 0.75rem;
  font-weight: 900;
  padding: 5px 12px;
  border-radius: 999px;
}

.role-admin {
  background: #fef3c7;
  color: #92400e;
}

.role-user {
  background: #ccfbf1;
  color: #0f766e;
}

/* STATS - CARD FLOAT STYLE */
.stats {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
  margin: 2rem 0;
}

.stat-box {
  background: white;
  border-radius: 18px;
  padding: 16px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 6px 20px rgba(15,23,42,0.05);
  transition: 0.2s;
}

.stat-box:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(15,23,42,0.08);
}

.stat-label {
  font-size: 0.75rem;
  color: #64748b;
}

.stat-value {
  margin-top: 6px;
  font-size: 1.1rem;
  font-weight: 900;
  color: #0f172a;
}

/* BIO - SOFT HIGHLIGHT */
.bio {
  margin-top: 1.5rem;
  padding: 1.2rem;
  background: linear-gradient(135deg, #ecfdf5, #f0fdfa);
  border: 1px solid #a7f3d0;
  border-radius: 18px;
  color: #334155;
  line-height: 1.6;
}

/* ACTION */
.actions {
  margin-top: 2.2rem;
  display: flex;
  justify-content: flex-end;
}

.btn-edit {
  padding: 11px 20px;
  border-radius: 999px;
  background: linear-gradient(135deg, #0f766e, #14b8a6);
  color: white;
  font-weight: 900;
  text-decoration: none;
  box-shadow: 0 10px 25px rgba(20,184,166,0.25);
  transition: 0.2s;
}

.btn-edit:hover {
  transform: translateY(-2px);
  opacity: 0.95;
}
</style>

<div class="profile-wrapper">

  <div class="profile-card">

    <!-- HEADER -->
    <div class="profile-header">

      <div class="profile-avatar">
        👤
      </div>

      <div>
        <div class="profile-name">
          <?= htmlspecialchars($user['username']) ?>
        </div>

        <span class="profile-role <?= $user['role'] === 'admin' ? 'role-admin' : 'role-user' ?>">
          <?= htmlspecialchars(strtoupper($user['role'])) ?>
        </span>
      </div>

    </div>

    <!-- STATS -->
    <div class="stats">

      <div class="stat-box">
        <div class="stat-label">Username</div>
        <div class="stat-value"><?= htmlspecialchars($user['username']) ?></div>
      </div>

      <div class="stat-box">
        <div class="stat-label">Role</div>
        <div class="stat-value"><?= htmlspecialchars($user['role']) ?></div>
      </div>

      <div class="stat-box">
        <div class="stat-label">Total Post</div>
        <div class="stat-value"><?= htmlspecialchars($post_count) ?></div>
      </div>

      <div class="stat-box">
        <div class="stat-label">Bergabung</div>
        <div class="stat-value">
          <?= htmlspecialchars(date('d M Y', strtotime($user['created_at']))) ?>
        </div>
      </div>

    </div>

    <!-- BIO -->
    <?php if ($user['bio']): ?>
      <div class="bio">
        <?= htmlspecialchars($user['bio']) ?>
      </div>
    <?php endif; ?>

    <!-- ACTION -->
    <div class="actions">
      <a href="edit_profile.php?id=<?= $user['id'] ?>" class="btn-edit">
        ✏️ Edit Profil
      </a>
    </div>

  </div>

</div>

<?php require __DIR__ . '/footer.php'; ?>