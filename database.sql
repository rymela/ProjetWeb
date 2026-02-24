-- Create database
CREATE DATABASE IF NOT EXISTS EspritBook;

-- Use the database
USE EspritBook;

-- Create book table (lowercase)
CREATE TABLE IF NOT EXISTS book (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publicationDate DATE,
    language VARCHAR(10),
    status VARCHAR(50),
    copies INT(11),
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO book (title, author, publicationDate, language, status, copies, category) VALUES
('Introduction to PHP', 'John Doe', '2023-01-15', 'AN', 'Disponible', 5, 'Technology'),
('Histoire de France', 'Marie Dupont', '2022-05-20', 'FR', 'Disponible', 3, 'History'),
('Web Development Guide', 'Alice Johnson', '2024-03-10', 'AN', 'Indisponible', 2, 'Technology'),
('LArt Moderne', 'Pierre Martin', '2021-11-05', 'FR', 'Disponible', 4, 'Arts');
