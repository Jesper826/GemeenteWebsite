CREATE TABLE IF NOT EXISTS nieuws (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(255) NOT NULL,
    samenvatting VARCHAR(500) NOT NULL,
    publicatiedatum DATE NOT NULL,
    status ENUM('concept', 'gepubliceerd') NOT NULL DEFAULT 'concept',
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS producten (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(255) NOT NULL,
    omschrijving TEXT NOT NULL,
    thema VARCHAR(100) NOT NULL,
    doelgroep VARCHAR(100) NOT NULL,
    status ENUM('concept', 'gepubliceerd') NOT NULL DEFAULT 'concept',
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projecten (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(255) NOT NULL,
    omschrijving TEXT NOT NULL,
    wijk VARCHAR(100) NOT NULL,
    status ENUM('gepland', 'bezig', 'afgerond') NOT NULL DEFAULT 'gepland',
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS aanvragen (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    soort ENUM('melding', 'afspraak') NOT NULL,
    naam VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    onderwerp VARCHAR(255) NOT NULL,
    bericht TEXT NOT NULL,
    status ENUM('nieuw', 'in_behandeling', 'afgerond') NOT NULL DEFAULT 'nieuw',
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS medewerkers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    wachtwoord_hash VARCHAR(255) NOT NULL,
    rol ENUM('beheerder', 'redacteur') NOT NULL DEFAULT 'redacteur',
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
