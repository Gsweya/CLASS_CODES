-- Slide 5-6: create the database and the table.
-- The lecture calls the table "students". Ours is "student" (singular),
-- so every PHP file in this folder uses "student".
--
-- Run it (Docker):
--   docker exec -i mysql-db mysql -uroot -p < setup.sql
-- Or XAMPP: paste it into the SQL tab of phpMyAdmin.

CREATE DATABASE IF NOT EXISTS college_db;

USE college_db;

CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    reg_no VARCHAR(30) NOT NULL,
    email VARCHAR(100)
);

-- Sample records (the lecture's two plus a few more).
INSERT INTO student (full_name, reg_no, email) VALUES
('John Peter', 'T24-001', 'john@gmail.com'),
('Mary James', 'T24-002', 'mary@gmail.com');
