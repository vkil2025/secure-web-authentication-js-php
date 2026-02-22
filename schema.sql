-- schema.sql
-- Create the database and table for this demo.

CREATE DATABASE IF NOT EXISTS secure_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE secure_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
