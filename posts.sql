CREATE DATABASE IF NOT EXISTS blog_app;
USE blog_app;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180),
  content TEXT,
  author VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (title, content, author) VALUES
('Blue Sky', 'A short note about the blue sky day.', 'Ravi'),
('Morning Breeze', 'Cool air passing through fields.', 'Anu'),
('Night Walk', 'Walking alone under street lamps.', 'Krish');
