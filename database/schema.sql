-- Лабораторная работа №8. Импортировать через phpMyAdmin.
CREATE DATABASE IF NOT EXISTS lab8_gallery
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab8_gallery;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NULL UNIQUE,
    contact_email VARCHAR(254) NULL,
    password_hash VARCHAR(255) NULL,
    recovery_hash VARCHAR(255) NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    original_file VARCHAR(80) NOT NULL UNIQUE,
    thumb_file VARCHAR(80) NOT NULL UNIQUE,
    original_name VARCHAR(255) NOT NULL,
    mime VARCHAR(30) NOT NULL,
    title VARCHAR(150) NOT NULL DEFAULT '',
    alt VARCHAR(200) NOT NULL DEFAULT '',
    views BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_photo_user FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_photos_popularity (views, id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    photo_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    author_name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comment_photo FOREIGN KEY (photo_id)
        REFERENCES photos(id) ON DELETE CASCADE,
    CONSTRAINT fk_comment_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_comments_photo (photo_id, id)
) ENGINE=InnoDB;
