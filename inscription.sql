
-- Création de la base de données --

CREATE DATABASE IF NOT EXISTS inscription
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

    -- Maintenant on explique a sql qu'on utilise la base de données des inscrits --
    USE inscription;
    -- Création de la table d'inscription --
CREATE TABLE IF NOT EXISTS inscrits (
    id_inscrit INT AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    email VARCHAR(200) NOT NULL,
    birthdate DATE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;