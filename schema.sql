CREATE DATABASE IF NOT EXISTS kalevalakino_portfolio CHARACTER SET utf8mb4;
USE kalevalakino_portfolio;

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    firstname     VARCHAR(100) NOT NULL,
    lastname      VARCHAR(100) NOT NULL,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL
);
