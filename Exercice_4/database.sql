CREATE DATABASE IF NOT EXISTS gestion_utilisateurs;
USE gestion_utilisateurs;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
);

INSERT IGNORE INTO utilisateurs (nom, email) VALUES
('Ali', 'ali@example.com'),
('Sara', 'sara@example.com');

ALTER TABLE utilisateurs ADD COLUMN IF NOT EXISTS Age INT NULL;

UPDATE utilisateurs SET Age = 20 WHERE email = 'ali@example.com';
UPDATE utilisateurs SET Age = 22 WHERE email = 'sara@example.com';
