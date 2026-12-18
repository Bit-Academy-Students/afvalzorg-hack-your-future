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

INSERT INTO `locations` (`location`, `safety_instructions`, `image_url`) VALUES
('Wieringermeer', 'dit is Wieringermeer.', 'https://www.afvalzorg.nl/uploads/2021/07/Luchtfoto_WIE2021-scaled-e1674655716236-415x260.jpg'),
('Nauerna', 'dit is Nauerna.', 'https://www.afvalzorg.nl/uploads/2026/06/Nauerna-5-5-2026-57-bewerkt-415x277.jpg'),
('Het Groene Schip', 'dit is Het Groene Schip. ', 'https://www.afvalzorg.nl/uploads/2017/06/Groene-schip-5-5-2026-8-bewerkt-415x277.jpg'),
('De Liede', 'dit is De Liede. ', 'https://www.afvalzorg.nl/uploads/2017/06/De-Liede-5-5-2026-42-bewerkt-415x277.jpg'),
('Zeeasterweg', 'dit is Zeeasterweg. ', 'https://www.afvalzorg.nl/uploads/2026/06/Lelystad-23-april-2026-34-bewerkt-415x277.jpg'),
('Geldermalsen', 'dit is Geldermalsen. ', 'https://www.afvalzorg.nl/uploads/2017/06/211176-415x311.jpg'),
('Brunssum', 'dit is Brunssum. ', 'https://www.afvalzorg.nl/uploads/2017/06/Brunssum-1-10-2025-69-bewerkt-415x277.jpg'),
('Belvédère Maastricht', 'dit is Belvédère Maastricht. ', 'https://www.afvalzorg.nl/uploads/2017/06/Maastricht-1-10-2025-18-bewerkt-415x277.jpg');