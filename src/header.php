<?php if (!isset($db)) require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GrowthSpace — Self Development Blog</title>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: #f4f7f6;
      color: #1f2937;
      line-height: 1.6;
      min-height: 100vh;
    }

    .navbar {
      background: linear-gradient(120deg, #0f766e 0%, #14b8a6 55%, #5eead4 100%);
      padding: 0 2rem;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 4px 20px rgba(15, 118, 110, 0.25);
    }
    .nav-inner {
      max-width: 1024px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 70px;
    }
    .nav-brand {
      color: white;
      font-size: 1.5rem;
      font-weight: 800;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      letter-spacing: 0.3px;
    }
    .nav-brand .logo-badge {
      width: 36px;
      height: 36px;
      background: rgba(255,255,255,0.18);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      backdrop-filter: blur(4px);
    }
    .nav-brand:hover { opacity: 0.92; }

    .nav-links { display: flex; gap: 8px; align-items: center; }
    .nav-links a {
      color: rgba(255,255,255,0.92);
      text-decoration: none;
      padding: 9px 18px;
      border-radius: 24px;
      font-size: 0.9rem;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .nav-links a:hover {
      background: rgba(255,255,255,0.18);
      color: white;
    }
    .nav-links .btn-write {
      background: white;
      color: #0f766e;
      box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    }
    .nav-links .btn-write:hover {
      background: #f0fdfa;
      color: #0f766e;
    }
    .nav-links .btn-register {
      background: rgba(255,255,255,0.15);
      border: 1.5px solid rgba(255,255,255,0.5);
    }
    .nav-links .btn-register:hover {
      background: rgba(255,255,255,0.25);
    }
    .nav-user {
      color: white;
      font-size: 0.82rem;
      padding: 6px 14px;
      background: rgba(255,255,255,0.18);
      border-radius: 20px;
      font-weight: 700;
    }

    .container {
      max-width: 1024px;
      margin: 2.5rem auto;
      padding: 0 1.5rem;
    }
    a { color: #0f766e; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .flash-error {
      background: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
    .flash-success {
      background: #f0fdfa;
      color: #0f766e;
      border: 1px solid #99f6e4;
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="nav-inner">
      <a href="index.php" class="nav-brand">
        <span class="logo-badge">🌱</span>
        GrowthSpace kelompok 1
      </a>
      <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="search.php">Cari</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="create.php" class="btn-write">✏️ Tulis</a>
          <a href="profile.php?id=<?= $_SESSION['user_id'] ?>">Profil</a>
          <a href="logout.php">Logout</a>
          <span class="nav-user"><?= $_SESSION['username'] ?></span>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php" class="btn-register">Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
  <div class="container">