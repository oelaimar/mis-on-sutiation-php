CREATE DATABASE IF NOT EXISTS userDB;

USE userDB;

CREATE TABLE IF NOT EXISTS useres(
    id INT AUTO_INCREMENT PRIMARY KEY,
    email varchar(100),
    password varchar(100)
);