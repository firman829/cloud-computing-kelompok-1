CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'user',
  bio TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  title VARCHAR(200),
  body TEXT,
  filename VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT,
  user_id INT,
  body TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, role, bio) VALUES
  ('admin', 'admin123', 'admin', 'Administrator blog praktikum'),
  ('user1', 'password', 'user', 'User pertama'),
  ('user2', 'qwerty', 'user', 'User kedua');

INSERT INTO posts (user_id, title, body) VALUES
  (1, 'Selamat Datang di Blog Praktikum!', 'Ini adalah blog untuk praktikum Cloud Computing. Silakan login, buat postingan, komentar, dan upload file. Selamat belajar!'),
  (2, 'Postingan Pertama Saya', 'Halo semua! Ini postingan pertama saya di blog praktikum. Semoga bermanfaat untuk belajar bersama.'),
  (1, 'Tips Belajar Cloud Computing', 'Cloud computing adalah teknologi yang memungkinkan kita menggunakan sumber daya komputasi melalui internet. Mulailah dengan memahami konsep dasar seperti virtualisasi, container, dan deployment.');

INSERT INTO comments (post_id, user_id, body) VALUES
  (1, 2, 'Terima kasih admin! Blog ini sangat membantu.'),
  (1, 3, 'Keren banget blognya!'),
  (2, 1, 'Selamat datang user1! Semangat belajar!');