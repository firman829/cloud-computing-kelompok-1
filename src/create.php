<?php require __DIR__ . '/config.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $body = $_POST['body'];
    $user_id = $_SESSION['user_id'];
    $filename = '';

    // Validasi upload file
    if (isset($_FILES['file']) && $_FILES['file']['size'] > 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'docx', 'txt'];
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            die('Tipe file tidak diizinkan.');
        }
        
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['file']['name']);
        $target = __DIR__ . '/uploads/' . $filename;
        move_uploaded_file($_FILES['file']['tmp_name'], $target);
    }

    // Prepared statement untuk INSERT post
    $stmt = $db->prepare("INSERT INTO posts (user_id, title, body, filename) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $body, $filename);
    $stmt->execute();
    header('Location: index.php');
    exit;
}
?>
<?php require __DIR__ . '/header.php'; ?>

<style>
  body {
    background: radial-gradient(circle at top, #f1f5f9, #eaf2f8);
    font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
  }

  .create-wrapper {
    max-width: 760px;
    margin: 4rem auto;
    padding: 0 1rem;
  }

  .create-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2.5rem;
    border: 1px solid rgba(226, 232, 240, 0.7);
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.1);
    position: relative;
    overflow: hidden;
  }

  .create-card::before {
    content: "";
    position: absolute;
    top: -120px;
    right: -120px;
    width: 240px;
    height: 240px;
    background: radial-gradient(circle, #14b8a6 0%, transparent 70%);
    opacity: 0.18;
  }

  .create-card h2 {
    font-size: 1.75rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 2rem;
    letter-spacing: -0.6px;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .form-group input[type="text"],
  .form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 1rem;
    transition: all 0.2s ease;
  }

  .form-group textarea {
    min-height: 260px;
    line-height: 1.6;
  }

  .form-group input:focus,
  .form-group textarea:focus {
    outline: none;
    border-color: #14b8a6;
    background: #fff;
    box-shadow: 0 0 0 5px rgba(20,184,166,0.15);
  }

  /* FILE UPLOAD UPGRADE */
  .file-upload {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    background: linear-gradient(180deg, #f8fafc, #ffffff);
    cursor: pointer;
    transition: all 0.25s ease;
    position: relative;
  }

  .file-upload:hover {
    border-color: #14b8a6;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(20,184,166,0.1);
  }

  .file-upload p {
    margin: 6px 0;
    color: #64748b;
    font-size: 0.9rem;
  }

  #fileName {
    margin-top: 10px;
    color: #0f766e;
    font-weight: 700;
    font-size: 0.9rem;
  }

  /* BUTTON PREMIUM */
  .btn-publish {
    width: 100%;
    padding: 14px 18px;
    border-radius: 16px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 800;
    color: white;
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    box-shadow: 0 10px 25px rgba(20,184,166,0.25);
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
  }

  .btn-publish:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 30px rgba(20,184,166,0.35);
  }

  .btn-publish:active {
    transform: translateY(0px);
  }

  /* SMALL UX TOUCH */
  .hint {
    font-size: 0.8rem;
    color: #94a3b8;
    margin-top: 6px;
  }
</style>

<div class="create-wrapper">
  <div class="create-card">
    <h2>✏️ Tulis Postingan Baru</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" placeholder="Judul postingan..." required>
      </div>
      <div class="form-group">
        <label>Konten</label>
        <textarea name="body" placeholder="Tulis isi postingan di sini..." required></textarea>
      </div>
      <div class="form-group">
        <label>Lampiran (opsional) - Format: jpg, jpeg, png, gif, pdf, docx, txt</label>
        <label class="file-upload" id="fileLabel">
          <input type="file" name="file" id="fileInput" onchange="document.getElementById('fileName').textContent = this.files[0].name">
          <p>📎 Klik untuk pilih file atau drag & drop</p>
          <p id="fileName" style="color:#0f766e; margin-top:4px; font-weight:600;"></p>
        </label>
      </div>
      <button type="submit" class="btn-publish">Publikasikan →</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>