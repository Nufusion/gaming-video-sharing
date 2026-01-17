CREATE DATABASE gaming_hub;
USE gaming_hub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(100),
    description TEXT,
    video_url VARCHAR(255),
    status ENUM('pending', 'approved') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    video_id INT,
    user_id INT,
    editing INT, content INT, creativity INT, soundtrack INT, quality INT,
    overall_score DECIMAL(3,1),
    review_text TEXT,
    UNIQUE(video_id, user_id),
    FOREIGN KEY (video_id) REFERENCES videos(id)
);