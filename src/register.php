<?php require __DIR__ . '/config.php'; ?>
<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Role di-hardcode 'user' - tidak mengambil dari input user
    $role = 'user';

    // Prepared statement untuk mencegah SQL Injection
    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);
    
    if ($stmt->execute()) {
        $success = "Akun berhasil dibuat! Silakan login.";
    } else {
        $error = "Gagal membuat akun: " . $db->error;
    }

    
}
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  .register-wrapper {
    max-width: 420px;
    margin: 2rem auto;
  }
  .register-card {
    background: white;
    border-radius: 16px;
    padding: 2.2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
  }
  .register-card h2 {
    text-align: center;
    margin-bottom: 0.5rem;
    font-size: 1.5rem;
    color: #1f2937;
  }
  .register-subtitle {
    text-align: center;
    color: #94a3b8;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
  }
  .form-group { margin-bottom: 1rem; }
  .form-group label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 4px;
  }
  .form-group input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: inherit;
    background: #f9fafb;
  }
  .form-group input:focus {
    outline: none;
    border-color: #14b8a6;
    background: white;
    box-shadow: 0 0 0 3px rgba(20,184,166,0.15);
  }
  .btn-register {
    width: 100%;
    padding: 11px;
    background: linear-gradient(135deg, #0f766e, #5eead4);
    color: white;
    border: none;
    border-radius: 24px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: 0.5rem;
  }
  .btn-register:hover { opacity: 0.9; }
  .register-footer {
    text-align: center;
    margin-top: 1.5rem;
    font-size: 0.9rem;
    color: #64748b;
  }
  .flash-error {
    background: #fee2e2;
    color: #dc2626;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
  }
  .flash-success {
    background: #d1fae5;
    color: #0f766e;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
  }
</style>

<div class="register-wrapper">
  <div class="register-card">
    <h2>🌱 Daftar Akun</h2>
    <p class="register-subtitle">Buat akun baru di GrowthSpace</p>

    <?php if ($error): ?>
      <div class="flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="flash-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input name="username" placeholder="Pilih username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input name="password" type="password" placeholder="Buat password" required>
      </div>
      <button type="submit" class="btn-register">Daftar</button>
    </form>

    <p class="register-footer">Sudah punya akun? <a href="login.php">Login di sini</a></p>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>