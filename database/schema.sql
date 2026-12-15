PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS commande_ligne;
DROP TABLE IF EXISTS etat_commande;
DROP TABLE IF EXISTS commande;
DROP TABLE IF EXISTS etat_table_gargote;
DROP TABLE IF EXISTS etat_plat;
DROP TABLE IF EXISTS historique_prix_plat;
DROP TABLE IF EXISTS etat_client;
DROP TABLE IF EXISTS table_gargote;
DROP TABLE IF EXISTS stock;
DROP TABLE IF EXISTS plat;
DROP TABLE IF EXISTS etat;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS client;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS role;


CREATE TABLE role (
    id              INTEGER PRIMARY KEY,
    nom_role        TEXT NOT NULL UNIQUE
);

CREATE TABLE user (
    id             INTEGER PRIMARY KEY,
    login          TEXT NOT NULL UNIQUE,
    password       TEXT NOT NULL,
    email          TEXT NOT NULL UNIQUE,
    id_role        INTEGER NOT NULL REFERENCES role(id)
);

CREATE TABLE client (
    id          INTEGER PRIMARY KEY,
    nom         TEXT NOT NULL,
    prenom      TEXT,
    telephone   TEXT UNIQUE,
    deleted_at  TEXT
);

CREATE TABLE categorie (
    id              INTEGER PRIMARY KEY,
    nom_categorie   TEXT NOT NULL UNIQUE
);

CREATE TABLE plat (
    id            INTEGER PRIMARY KEY,
    nom_plat      TEXT    NOT NULL UNIQUE,
    prix          NUMERIC NOT NULL CHECK (prix >= 0),
    id_categorie  INTEGER NOT NULL REFERENCES categorie(id)
);

CREATE TABLE stock (
    id            INTEGER PRIMARY KEY,
    id_plat       INTEGER NOT NULL REFERENCES plat(id),
    quantite      INTEGER NOT NULL CHECK (quantite >= 0)
);

CREATE TABLE etat (
    id            INTEGER PRIMARY KEY,
    nom_etat    TEXT    NOT NULL UNIQUE
);

CREATE TABLE etat_client (
    id INTEGER PRIMARY KEY,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_etat INTEGER NOT NULL REFERENCES etat(id),
    id_client INTEGER NOT NULL REFERENCES client(id)
);

CREATE TABLE etat_plat (
    id                  INTEGER PRIMARY KEY,
    date                TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_etat           INTEGER NOT NULL REFERENCES etat(id),
    id_plat           INTEGER NOT NULL REFERENCES plat(id)
);

CREATE TABLE historique_prix_plat (
    id            INTEGER PRIMARY KEY,
    date          TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    prix          NUMERIC NOT NULL CHECK (prix >= 0),
    id_plat       INTEGER NOT NULL REFERENCES plat(id)
);

CREATE TABLE table_gargote (
    id            INTEGER PRIMARY KEY,
    numero_table  INTEGER NOT NULL UNIQUE CHECK (numero_table > 0)
);

CREATE TABLE etat_table_gargote (
    id                  INTEGER PRIMARY KEY,
    date                TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_etat           INTEGER NOT NULL REFERENCES etat(id),
    id_table_gargote    INTEGER NOT NULL REFERENCES table_gargote(id)
);

CREATE TABLE commande (
    id                  INTEGER PRIMARY KEY,
    date_commande       TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_table_gargote    INTEGER NOT NULL REFERENCES table_gargote(id),
    id_client           INTEGER NOT NULL REFERENCES client(id),
    id_user             INTEGER NOT NULL REFERENCES user(id),
    id_etat_actuel      INTEGER NOT NULL REFERENCES etat(id),
    total               NUMERIC NOT NULL DEFAULT 0 CHECK (total >= 0)
);

-- Le tableau de bord cherche les commandes par date : l'index évite de relire toute la table.
CREATE INDEX idx_commande_date ON commande (date_commande);

CREATE TABLE etat_commande (
    id                  INTEGER PRIMARY KEY,
    date                TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_etat           INTEGER NOT NULL REFERENCES etat(id),
    id_commande    INTEGER NOT NULL REFERENCES commande(id)
);

CREATE TABLE commande_ligne (
    id             INTEGER PRIMARY KEY,
    id_commande    INTEGER NOT NULL REFERENCES commande(id),
    id_plat        INTEGER NOT NULL REFERENCES plat(id),
    quantite       INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire  NUMERIC NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (id_commande, id_plat)
);