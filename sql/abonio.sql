DROP DATABASE IF EXISTS abonio;
CREATE DATABASE abonio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE abonio;

CREATE TABLE utilisateur (
    id_utilisateur     INT AUTO_INCREMENT PRIMARY KEY,
    pseudo             VARCHAR(50)  NOT NULL,
    email              VARCHAR(254) NOT NULL UNIQUE,
    mot_de_passe_hash  VARCHAR(255) NOT NULL,
    date_inscription   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    role               VARCHAR(20)  NOT NULL DEFAULT 'utilisateur',
    CONSTRAINT chk_role CHECK (role IN ('utilisateur', 'administrateur'))
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id_categorie   INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE fournisseur (
    id_fournisseur   INT AUTO_INCREMENT PRIMARY KEY,
    nom_fournisseur  VARCHAR(100) NOT NULL UNIQUE,
    site_web         VARCHAR(255) NULL,
    logo             VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE abonnement (
    id_abonnement            INT AUTO_INCREMENT PRIMARY KEY,
    nom_abonnement           VARCHAR(100)  NOT NULL,
    prix                     DECIMAL(8,2)  NOT NULL,
    frequence                VARCHAR(20)   NOT NULL,
    date_renouvellement      DATE          NOT NULL,
    date_limite_resiliation  DATE          NULL,
    statut                   VARCHAR(20)   NOT NULL DEFAULT 'actif',
    notes                    TEXT          NULL,
    favori                   BOOLEAN       NOT NULL DEFAULT FALSE,
    id_utilisateur           INT           NOT NULL,
    id_categorie             INT           NOT NULL,
    id_fournisseur           INT           NULL,

    CONSTRAINT fk_abonnement_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_abonnement_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie (id_categorie),
    CONSTRAINT fk_abonnement_fournisseur FOREIGN KEY (id_fournisseur)
        REFERENCES fournisseur (id_fournisseur) ON DELETE SET NULL,

    CONSTRAINT chk_prix      CHECK (prix >= 0),
    CONSTRAINT chk_frequence CHECK (frequence IN ('mensuel', 'annuel')),
    CONSTRAINT chk_statut    CHECK (statut IN ('actif', 'souhaite_resilier', 'demande_envoyee', 'resilie'))
) ENGINE=InnoDB;

INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash) VALUES
('Demo', 'demo@abonio.fr', '$2y$10$Fs3qMmidgjKLzcwMwESfg.nOAjBFPv70yOuV8LtoQN0g0sv5ERGLK');

INSERT INTO categorie (nom_categorie) VALUES
('Streaming'), ('Musique'), ('Télécom'), ('Sport');

INSERT INTO fournisseur (nom_fournisseur, site_web) VALUES
('Netflix',   'https://www.netflix.com'),
('Spotify',   'https://www.spotify.com'),
('Orange',    'https://www.orange.fr'),
('Basic-Fit', 'https://www.basic-fit.com'),
('Amazon',    'https://www.amazon.fr');

INSERT INTO abonnement (nom_abonnement, prix, frequence, date_renouvellement, id_utilisateur, id_categorie, id_fournisseur) VALUES
('Netflix',        13.49, 'mensuel', '2026-12-12', 1, 1, 1),
('Spotify',        10.99, 'mensuel', '2026-12-18', 1, 2, 2),
('Forfait mobile', 19.99, 'mensuel', '2026-12-25', 1, 3, 3),
('Salle de sport', 24.99, 'mensuel', '2026-12-02', 1, 4, 4),
('Prime',          69.90, 'annuel',  '2027-03-14', 1, 1, 5);
