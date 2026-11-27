-- CPIT405 Lab 10 | Import using phpMyAdmin or MariaDB command line.
CREATE DATABASE IF NOT EXISTS cpit405_lab10 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpit405_lab10;
CREATE TABLE IF NOT EXISTS resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  category VARCHAR(40) NOT NULL,
  url VARCHAR(2048) NOT NULL
);
INSERT INTO resources (title,category,url) VALUES
('PHP Manual','PHP','https://www.php.net/manual/en/'),
('React Learning','React','https://react.dev/learn'),
('MDN JavaScript','JavaScript','https://developer.mozilla.org/en-US/docs/Web/JavaScript');
