<?php require __DIR__ . '/config.php'; ?>
<?php
$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

// Ubah dari GET ke POST untuk keamanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepared statement untuk mencegah SQL Injection
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: $redirect");
        exit;
    } else {
        $error = "Login gagal. Username atau password salah.";
    }
}
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  .login-wrapper {
    max-width: 420px;
    margin: 2rem auto;
  }
  .login-card {
    background: white;
    border-radius: 16px;
    padding: 2.2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
  }
  .login-card h2 {
    text-align: center;
    margin-bottom: 0.5rem;
    color: #1f2937;
    font-size: 1.5rem;
  }
  .login-subtitle {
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
    transition: border-color 0.2s;
    background: #f9fafb;
  }
  .form-group input:focus {
    outline: none;
    border-color: #14b8a6;
    background: white;
    box-shadow: 0 0 0 3px rgba(20,184,166,0.15);
  }
  .btn-login {
    width: 100%;
    padding: 11px;
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    color: white;
    border: none;
    border-radius: 24px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: 0.5rem;
    transition: opacity 0.2s;
  }
  .btn-login:hover { opacity: 0.9; }
  .login-footer {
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
</style>

<div class="login-wrapper">
  <div class="login-card">
    <h2>👋 Login</h2>
    <p class="login-subtitle">Masuk ke akun GrowthSpace kamu</p>

    <?php if ($error): ?>
      <div class="flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Ubah method dari GET ke POST -->
    <form method="POST" action="login.php">
      <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
      <div class="form-group">
        <label>Username</label>
        <input name="username" placeholder="Masukkan username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input name="password" type="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn-login">Login</button>
    </form>

    <p class="login-footer">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>