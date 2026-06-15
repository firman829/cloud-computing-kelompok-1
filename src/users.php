<?php require __DIR__ . '/config.php'; ?>
<?php require __DIR__ . '/header.php'; ?>

<?php
// AUTH CHECK - Hanya admin yang bisa melihat daftar user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses ditolak.');
}
?>

<style>
  .users-wrapper { max-width: 680px; margin: 1rem auto; }
  .users-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid #e6efee;
  }
  .users-card h2 { font-size: 1.3rem; margin-bottom: 1rem; color: #1f2937; }
  .users-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
  }
  .users-table th {
    background: #f0fdfa;
    padding: 10px 14px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #ccfbf1;
  }
  .users-table td {
    padding: 10px 14px;
    border-bottom: 1px solid #f1f5f9;
    color: #475569;
  }
  .users-table tr:hover { background: #f0fdfa; }
  .badge {
    padding: 2px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 700;
  }
  .badge-admin { background: #fef3c7; color: #92400e; }
  .badge-user { background: #ccfbf1; color: #0f766e; }
</style>

<div class="users-wrapper">
  <div class="users-card">
    <h2>👥 Daftar Pengguna</h2>

    <table class="users-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Password</th>
          <th>Role</th>
          <th>Bergabung</th>
          <th>Profil</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $users = $db->query("SELECT * FROM users ORDER BY id ASC");
        while ($u = $users->fetch_assoc()):
        ?>
        <tr>
          <td><?= htmlspecialchars($u['id']) ?></td>
          <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
          <td>••••••••</td> <!-- Password disembunyikan -->
          <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
          <td><?= htmlspecialchars(date('d M Y', strtotime($u['created_at']))) ?></td>
          <td><a href="profile.php?id=<?= $u['id'] ?>">Lihat</a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>