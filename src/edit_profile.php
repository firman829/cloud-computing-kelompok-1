<?php require __DIR__ . '/config.php'; ?>
<?php
// Auth check - hanya pemilik akun atau admin yang bisa edit
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Casting (int) untuk mencegah SQL Injection
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    die('ID tidak valid.');
}

// Cek apakah user yang login adalah pemilik atau admin
if ($_SESSION['user_id'] != $id && $_SESSION['role'] !== 'admin') {
    die('Anda tidak memiliki izin untuk mengedit profil ini.');
}

// Prepared statement untuk SELECT user
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    die('User tidak ditemukan.');
}
$user = $res->fetch_assoc();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $bio = $_POST['bio'];

    // Prepared statement untuk UPDATE
    $stmt = $db->prepare("UPDATE users SET password = ?, bio = ? WHERE id = ?");
    $stmt->bind_param("ssi", $password, $bio, $id);
    $stmt->execute();
    
    $success = "Profil berhasil diupdate!";
    
    // Refresh data
    $stmt2 = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $user = $stmt2->get_result()->fetch_assoc();
}
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  body {
    background: linear-gradient(135deg, #eef2f7, #f8fafc);
    font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
  }

  .edit-wrapper {
    max-width: 620px;
    margin: 4rem auto;
    padding: 0 1rem;
  }

  .edit-card {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-radius: 22px;
    padding: 2.5rem;
    border: 1px solid rgba(226,232,240,0.7);
    box-shadow: 0 25px 60px rgba(15, 23, 42, 0.1);
    position: relative;
    overflow: hidden;
  }

  .edit-card::before {
    content: "";
    position: absolute;
    top: -140px;
    right: -140px;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, #14b8a6 0%, transparent 70%);
    opacity: 0.18;
  }

  .edit-card h2 {
    font-size: 1.8rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 2rem;
    letter-spacing: -0.6px;
  }

  /* FORM STRUCTURE */
  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-group label {
    display: block;
    font-size: 0.78rem;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 8px;
  }

  .form-group input,
  .form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 0.95rem;
    transition: all 0.2s ease;
  }

  .form-group textarea {
    min-height: 140px;
    line-height: 1.6;
  }

  .form-group input:focus,
  .form-group textarea:focus {
    outline: none;
    border-color: #14b8a6;
    background: #fff;
    box-shadow: 0 0 0 5px rgba(20,184,166,0.12);
  }

  .form-group input[readonly] {
    background: #eef2f7;
    color: #64748b;
    cursor: not-allowed;
  }

  /* PASSWORD FIELD WARNING STYLE */
  .danger-note {
    font-size: 0.8rem;
    color: #ef4444;
    margin-top: 6px;
  }

  /* BUTTON */
  .btn-save {
    width: 100%;
    padding: 14px 16px;
    border-radius: 16px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 800;
    color: white;
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    box-shadow: 0 12px 30px rgba(20,184,166,0.25);
    transition: all 0.2s ease;
  }

  .btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 40px rgba(20,184,166,0.35);
  }

  .btn-save:active {
    transform: translateY(0);
  }

  /* SUCCESS ALERT */
  .flash-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 14px;
    border-radius: 14px;
    margin-bottom: 1.5rem;
    font-weight: 600;
  }
</style>

<div class="edit-wrapper">
  <div class="edit-card">
    <h2>✏️ Edit Profil — <?= htmlspecialchars($user['username']) ?></h2>

    <?php if ($success): ?>
      <div class="flash-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input value="<?= htmlspecialchars($user['username']) ?>" readonly>
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input name="password" type="text" value="<?= htmlspecialchars($user['password']) ?>" placeholder="Password baru">
      </div>
      <div class="form-group">
        <label>Bio</label>
        <textarea name="bio" placeholder="Tulis bio kamu..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="btn-save">Simpan Perubahan</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>