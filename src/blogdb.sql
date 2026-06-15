-- CloudBlog Database Dump
-- Generated: 2026-06-10

CREATE DATABASE IF NOT EXISTS blogdb;
USE blogdb;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) DEFAULT 'user',
  bio TEXT DEFAULT '',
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

INSERT INTO users VALUES (1, 'admin', 'admin123', 'admin', 'Administrator', NOW());
INSERT INTO users VALUES (2, 'user1', 'password', 'user', 'User pertama', NOW());
INSERT INTO users VALUES (3, 'user2', 'qwerty', 'user', 'User kedua', NOW());

-- MySQL credentials: bloguser / blogpass
-- MySQL root: root / rootpass
