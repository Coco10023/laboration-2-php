-- Skapa databasen om den inte redan finns
CREATE DATABASE IF NOT EXISTS bucketlist_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Välj databasen
USE bucketlist_db;

-- Skapa tabellen för Bucketlist
CREATE TABLE IF NOT EXISTS bucketlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    priority INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
