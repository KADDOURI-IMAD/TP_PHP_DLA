CREATE DATABASE IF NOT EXISTS gestion_users;
USE gestion_users;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    age INT,
    password VARCHAR(255)
);
