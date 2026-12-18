-- Dit bestand maakt de tabellen en voorbeeldgegevens voor de Afvalzorg-applicatie aan.

DROP DATABASE IF EXISTS afvalzorg;

CREATE DATABASE afvalzorg
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE afvalzorg;

CREATE TABLE users (
    user_id MEDIUMINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    voornaam TEXT NOT NULL,
    achternaam TEXT NOT NULL,
    password VARCHAR(255) NOT NULL,
    E_MAIL VARCHAR(255) NOT NULL UNIQUE,
    persoon ENUM ('werknemer', 'leverancier', 'chauffeur', 'werkgever') NOT NULL,
    telefoonnummer VARCHAR(50) NOT NULL,
    location VARCHAR(255) NOT NULL DEFAULT "Niet op locatie"
);

CREATE TABLE `locations` (
    locationid MEDIUMINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    location varchar(255) NOT NULL,
    safety_instructions TEXT,
    image_url VARCHAR(2048) NULL
);


CREATE TABLE `check_logs` (
    id MEDIUMINT AUTO_INCREMENT PRIMARY KEY,
    user_id MEDIUMINT NOT NULL,
    action enum('checkin', 'checkout') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    location varchar(255) NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE user_instruction_signatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    instruction_id INT NOT NULL,
    signed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    accepted BOOLEAN NOT NULL DEFAULT TRUE
);

INSERT INTO `locations` (`location`, `safety_instructions`) VALUES
('Wieringermeer', 'dit is Wieringermeer. '),
('Nauerna', 'dit is Nauerna. '),
('Het Groene Schip', 'dit is Het Groene Schip. '),
('De Liede', 'dit is De Liede. '),
('Zeeasterweg', 'dit is Zeeasterweg. '),
('Geldermalsen', 'dit is Geldermalsen. '),
('Brunssum', 'dit is Brunssum. '),
('Belvédère Maastricht', 'dit is Belvédère Maastricht. ');