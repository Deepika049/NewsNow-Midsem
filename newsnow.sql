CREATE DATABASE IF NOT EXISTS newsnow;
USE newsnow;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category_id INT,
    author VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
);

INSERT IGNORE INTO categories (name) VALUES
('Technology'),
('Artificial Intelligence'),
('Cybersecurity'),
('Science'),
('Gadgets');

INSERT INTO articles (title, category_id, author, image, content)
SELECT 'Introduction to Artificial Intelligence',
       (SELECT id FROM categories WHERE name = 'Artificial Intelligence'),
       'NewsNow Team', '',
       'Artificial Intelligence is a technology that allows computers to perform tasks that usually need human intelligence. It is used in learning, problem solving and recognizing patterns.'
WHERE NOT EXISTS (SELECT 1 FROM articles WHERE title = 'Introduction to Artificial Intelligence');

INSERT INTO articles (title, category_id, author, image, content)
SELECT 'Why Cybersecurity is Important',
       (SELECT id FROM categories WHERE name = 'Cybersecurity'),
       'NewsNow Team', '',
       'Cybersecurity helps protect computers, networks and personal information from online attacks. Strong passwords and software updates can improve online safety.'
WHERE NOT EXISTS (SELECT 1 FROM articles WHERE title = 'Why Cybersecurity is Important');

INSERT INTO articles (title, category_id, author, image, content)
SELECT 'Latest Technology Developments',
       (SELECT id FROM categories WHERE name = 'Technology'),
       'NewsNow Team', '',
       'Technology continues to change the way people communicate, learn and work. New developments can make everyday tasks easier and faster.'
WHERE NOT EXISTS (SELECT 1 FROM articles WHERE title = 'Latest Technology Developments');
