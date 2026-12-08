
PRAGMA foreign_keys = ON;

-- ROLES
INSERT INTO role (nom_role) VALUES
    ('Visiteur'),
    ('Utilisateur'),
    ('Gestionnaire'),
    ('Administrateur');


-- UTILISATEURS
INSERT INTO user (login, password, email, id_role) VALUES
    ('Admin', 'Admin', 'admin@gmail.com', 4);


-- CATEGORIES
INSERT INTO categorie (nom_categorie) VALUES
    ('Plat'),
    ('Boisson'),
    ('Dessert');


-- PLATS
INSERT INTO plat (nom_plat, prix, id_categorie) VALUES
    ('Riz cantonnais', 2000, 1),
    ('Poulet rôti',    8000, 1),
    ('Jus de fruit',  2500, 2),
    ('Café',           1000, 2);


-- HISTORIQUE DES PRIX
INSERT INTO historique_prix_plat (prix, id_plat) VALUES
    (2000, 1),
    (8000, 2),
    (2500, 3),
    (1000, 4);


-- TABLES DE LA GARGOTE
INSERT INTO table_gargote (numero_table) VALUES
    (1),
    (2),
    (3),
    (4),
    (5);


-- ETATS
INSERT INTO etat (nom_etat) VALUES
    ('Libre'),
    ('Occupée'),
    ('Disponible'),
    ('Indisponible'),
    ('En préparation'),
    ('Prête'),
    ('Servie'),
    ('Annulée');


-- ETAT DES TABLES
INSERT INTO etat_table_gargote (id_etat, id_table_gargote) VALUES
    (1, 1),
    (2, 2),
    (2, 3),
    (1, 4),
    (1, 5);


-- COMMANDES
INSERT INTO commande (date_commande, id_table_gargote) VALUES
    (datetime('now', '-2 hours'), 3),
    (datetime('now', '-1 hour'),  1);


-- ETATS DES COMMANDES
INSERT INTO etat_commande (id_etat, id_commande) VALUES
    (5, 1),
    (3, 2);


-- LIGNES DE COMMANDES
INSERT INTO commande_ligne
    (id_commande, id_plat, quantite, prix_unitaire) VALUES
    (1, 1, 1, 2000),
    (1, 2, 2, 8000),
    (1, 3, 1, 2500),
    (2, 4, 2, 1000);
