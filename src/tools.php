<?php require __DIR__ . '/config.php'; ?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  .tools-wrapper { max-width: 680px; margin: 1rem auto; }
  .tool-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem 2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    margin-bottom: 1.2rem;
  }
  .tool-card h3 {
    font-size: 1.1rem;
    margin-bottom: 0.8rem;
    color: #1e293b;
  }
  .tool-card p {
    color: #64748b;
    font-size: 0.9rem;
    margin-bottom: 1rem;
  }
  .tool-form {
    display: flex;
    gap: 8px;
  }
  .tool-form input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9rem;
    font-family: 'Courier New', monospace;
    background: #f9fafb;
  }
  .tool-form input:focus {
    outline: none;
    border-color: #2563eb;
    background: white;
  }
  .tool-form button {
    padding: 10px 18px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
  }
  .tool-output {
    margin-top: 1rem;
    padding: 1rem;
    background: #1e293b;
    color: #a5f3fc;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
    white-space: pre-wrap;
    overflow-x: auto;
    max-height: 300px;
    overflow-y: auto;
  }
</style>

<div class="tools-wrapper">
  <h2 style="margin-bottom: 1rem;"> Server Tools</h2>

  <div class="tool-card">
    <h3>📡 Ping Test</h3>
    <p>Cek konektivitas ke host atau IP address.</p>
    <form method="GET" class="tool-form">
      <input name="ip" placeholder="Masukkan IP atau hostname (misal: google.com)" value="<?= htmlspecialchars($_GET['ip'] ?? '') ?>">
      <button type="submit">Ping</button>
    </form>
    <?php if (isset($_GET['ip']) && $_GET['ip'] !== ''): ?>
      <div class="tool-output"><?php
        $ip = $_GET['ip'];
        // Validasi input hanya karakter yang diizinkan
        if (preg_match('/^[a-zA-Z0-9.\-]+$/', $ip)) {
            echo htmlspecialchars(shell_exec("ping -c 3 " . escapeshellarg($ip)));
        } else {
            echo "Input tidak valid.";
        }
      ?></div>
    <?php endif; ?>
  </div>

  <div class="tool-card">
    <h3>DNS Lookup</h3>
    <p>Lihat record DNS dari sebuah domain.</p>
    <form method="GET" class="tool-form">
      <input name="domain" placeholder="Masukkan domain (misal: google.com)" value="<?= htmlspecialchars($_GET['domain'] ?? '') ?>">
      <button type="submit">Lookup</button>
    </form>
    <?php if (isset($_GET['domain']) && $_GET['domain'] !== ''): ?>
      <div class="tool-output"><?php
        $domain = $_GET['domain'];
        // Validasi input hanya karakter yang diizinkan
        if (preg_match('/^[a-zA-Z0-9.\-]+$/', $domain)) {
            echo htmlspecialchars(shell_exec("nslookup " . escapeshellarg($domain)));
        } else {
            echo "Input tidak valid.";
        }
      ?></div>
    <?php endif; ?>
  </div>

  <!-- PHP SANDBOX - TELAH DIHAPUS (RCE FIX) -->
</div>

<?php require __DIR__ . '/footer.php'; ?>