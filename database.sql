
CREATE DATABASE IF NOT EXISTS voyenza
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE voyenza;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT(11) NOT NULL AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
);

-- Table des voyages
CREATE TABLE IF NOT EXISTS voyages (
    id INT(11) NOT NULL AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    duree INT(11) NOT NULL,
    prix_economy DECIMAL(10,2) NOT NULL,
    prix_business DECIMAL(10,2) NOT NULL,
    compagnie_aerienne VARCHAR(100) NOT NULL,
    numero_vol VARCHAR(100) NOT NULL,
    date_depart DATETIME DEFAULT NULL,
    date_arrivee DATETIME NOT NULL,
    nom_capitaine VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

