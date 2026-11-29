PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS abonnement;
DROP TABLE IF EXISTS fournisseur;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
    id                 INTEGER PRIMARY KEY,
    pseudo             TEXT    NOT NULL,
    email              TEXT    NOT NULL UNIQUE,
    mot_de_passe_hash  TEXT    NOT NULL,
    date_inscription   TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    role               TEXT    NOT NULL DEFAULT 'utilisateur'
                       CHECK (role IN ('utilisateur', 'administrateur'))
);

CREATE TABLE categorie (
    id   INTEGER PRIMARY KEY,
    nom  TEXT    NOT NULL UNIQUE
);

CREATE TABLE fournisseur (
    id        INTEGER PRIMARY KEY,
    nom       TEXT    NOT NULL UNIQUE COLLATE NOCASE,
    site_web  TEXT,
    logo      TEXT
);

CREATE TABLE abonnement (
    id                       INTEGER PRIMARY KEY,
    nom                      TEXT    NOT NULL,
    prix                     REAL    NOT NULL CHECK (prix >= 0),
    frequence                TEXT    NOT NULL CHECK (frequence IN ('mensuel', 'annuel')),
    date_renouvellement      TEXT    NOT NULL,
    date_limite_resiliation  TEXT,
    statut                   TEXT    NOT NULL DEFAULT 'actif'
                             CHECK (statut IN ('actif', 'souhaite_resilier', 'demande_envoyee', 'resilie')),
    notes                    TEXT,
    favori                   INTEGER NOT NULL DEFAULT 0 CHECK (favori IN (0, 1)),
    id_utilisateur           INTEGER NOT NULL REFERENCES utilisateur (id) ON DELETE CASCADE,
    id_categorie             INTEGER NOT NULL REFERENCES categorie (id),
    id_fournisseur           INTEGER REFERENCES fournisseur (id) ON DELETE SET NULL
);

INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role) VALUES
('Demo',      'demo@abonio.fr',    '$2y$10$JT2CrBrXQWCdJcfs/Df11.YD7.io2.h68KqmE.eX2yL4LHRuplAfG', 'utilisateur');

INSERT INTO categorie (nom) VALUES
('Streaming'), ('Musique'), ('Télécom'), ('Sport');

INSERT INTO fournisseur (nom, site_web) VALUES
('Netflix',   'https://www.netflix.com'),
('Spotify',   'https://www.spotify.com'),
('Orange',    'https://www.orange.fr'),
('Basic-Fit', 'https://www.basic-fit.com'),
('Amazon',    'https://www.amazon.fr');

INSERT INTO abonnement (nom, prix, frequence, date_renouvellement, id_utilisateur, id_categorie, id_fournisseur) VALUES
('Netflix',        13.49, 'mensuel', '2026-12-12', 1, 1, 1),
('Spotify',        10.99, 'mensuel', '2026-12-18', 1, 2, 2),
('Forfait mobile', 19.99, 'mensuel', '2026-12-25', 1, 3, 3),
('Salle de sport', 24.99, 'mensuel', '2026-12-02', 1, 4, 4),
('Prime',          69.90, 'annuel',  '2027-03-14', 1, 1, 5);
