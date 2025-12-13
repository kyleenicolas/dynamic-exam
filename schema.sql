CREATE DATABASE IF NOT EXISTS resume_system;
USE resume_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password)
VALUES ('lk', '123');

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, description) VALUES
('Attendance System', 'A web-based attendance tool that records daily logs and improves accuracy'),
('School Newspaper System', 'Digital platform for publishing school news and announcements'),
('Fiverr System', 'A freelancing service system for requesting and offering services'),
('User Management System', 'Role-based system for managing user access'),
('Order Management System', 'Tracks customer orders and inventory workflow');

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL
);

INSERT INTO skills (skill_name) VALUES
('HTML'),
('CSS'),
('JavaScript');

CREATE TABLE education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school VARCHAR(150) NOT NULL,
    course VARCHAR(100) NOT NULL
);

INSERT INTO education (school, course) VALUES
('Emilio Aguinaldo College', 'BS Computer Science');

CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    organization VARCHAR(150) NOT NULL,
    description TEXT
);

INSERT INTO certificates (organization, description) VALUES
('Phosclay Chemical Manufacturer', 'Assisted with digital processes'),
('REM Medical', 'Completed Life Support Training');
