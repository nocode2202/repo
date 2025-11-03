-- SQL setup for blog posts CRUD
CREATE DATABASE IF NOT EXISTS wp_prac_blog;
USE wp_prac_blog;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


