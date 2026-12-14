
PRAGMA foreign_keys = ON;

-- ROLES
INSERT INTO role (nom_role) VALUES
    ('Visiteur'),
    ('Utilisateur'),
    ('Gestionnaire'),
    ('Administrateur');


-- UTILISATEURS
INSERT INTO user (login, password, email, id_role) VALUES
    ('Admin', '$2y$10$AOKOxXVd9Y1BqnxVYu/04.4Nu3KXeBdraos5KMTm3/xp/DcljUF9W', 'admin@gmail.com', 4),
    ('Gestionnaire', '$2y$10$woJiF7sQZpWQirsyOspCyuzePx5E8O70k2QQ3LFY.FmKfPDFirolS', 'gestionnaire@gmail.com', 3),
    ('Serveur1', '$2y$10$IVgCPYmIv/uLH1uNuglW..HVFYvJ6kl/AB4Er9dxKcdqXP1MPTfhi', 'serveur1@gmail.com', 2),
    ('Serveur2', '$2y$10$2NXO4rwQ5wmmwLCiFZc3fewgLq2sMOj9c8UwtoseebpHlsaZc/xli', 'serveur2@gmail.com', 2);


-- CLIENTS (deleted_at vide = client actif)
INSERT INTO client (nom, prenom, telephone) VALUES
    ('Rakoto',      'Jean',     '0340000001'),
    ('Rabe',        'Marie',    '0340000002'),
    ('Randria',     'Paul',     '0340000003'),
    ('Razafy',      'Hery',     '0340000004'),
    ('Rasoa',       'Lalao',    '0340000005'),
    ('Andria',      'Feno',     '0340000006'),
    ('Ravelo',      'Nirina',   '0340000007'),
    ('Rajaona',     'Tiana',    '0340000008'),
    ('Rasolo',      'Mamy',     '0340000009'),
    ('Ranaivo',     'Haja',     '0340000010'),
    ('Rakotobe',    'Fara',     '0340000011'),
    ('Ratsimba',    'Zo',       '0340000012');

-- Un client déjà supprimé (suppression logique), pour tester la liste des clients supprimés
INSERT INTO client (nom, prenom, telephone, deleted_at) VALUES
    ('Rabary',      'Soa',      '0340000013', datetime('now', '-1 day'));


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

-- STOCK
INSERT INTO stock (id_plat, quantite) VALUES
    (1, 20),
    (2, 15),
    (3, 30),
    (4, 25);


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
    ('Annulée'),
    ('Actif'),
    ('Supprimé'),
    ('Brouillon'),
    ('Validée'),
    ('Livrée');


-- ETAT DES TABLES
INSERT INTO etat_table_gargote (id_etat, id_table_gargote) VALUES
    (1, 1),
    (2, 2),
    (2, 3),
    (1, 4),
    (1, 5);


-- ETAT DES CLIENTS (historique : 10 = Supprimé)
INSERT INTO etat_client (date, id_etat, id_client) VALUES
    (datetime('now', '-1 day'), 10, 13);


-- COMMANDES
INSERT INTO commande (date_commande, id_table_gargote, id_client, id_user, id_etat_actuel, total) VALUES
    (datetime('now', '-2 hours'), 3, 1, 3, 12, 20500),
    (datetime('now', '-1 hour'),  1, 2, 4, 11, 2000);

-- Commandes des jours précédents (saisies par le gestionnaire), pour le graphique du tableau de bord
-- États : 8 = Annulée, 11 = Brouillon, 12 = Validée, 13 = Livrée
INSERT INTO commande (date_commande, id_table_gargote, id_client, id_user, id_etat_actuel, total) VALUES
    (datetime('now', '-1 day'),  2, 3, 2, 13, 5000),
    (datetime('now', '-2 days'), 4, 4, 2, 13, 13000),
    (datetime('now', '-3 days'), 5, 5, 2, 8,  2000),
    (datetime('now', '-4 days'), 1, 6, 2, 13, 16000),
    (datetime('now', '-6 days'), 3, 7, 2, 13, 8000);


-- ETATS DES COMMANDES
INSERT INTO etat_commande (id_etat, id_commande) VALUES
    (11, 1),
    (12, 1),
    (11, 2);

INSERT INTO etat_commande (date, id_etat, id_commande) VALUES
    (datetime('now', '-1 day'),  11, 3), (datetime('now', '-1 day'),  12, 3), (datetime('now', '-1 day'),  13, 3),
    (datetime('now', '-2 days'), 11, 4), (datetime('now', '-2 days'), 12, 4), (datetime('now', '-2 days'), 13, 4),
    (datetime('now', '-3 days'), 11, 5), (datetime('now', '-3 days'), 8,  5),
    (datetime('now', '-4 days'), 11, 6), (datetime('now', '-4 days'), 12, 6), (datetime('now', '-4 days'), 13, 6),
    (datetime('now', '-6 days'), 11, 7), (datetime('now', '-6 days'), 12, 7), (datetime('now', '-6 days'), 13, 7);


-- LIGNES DE COMMANDES
INSERT INTO commande_ligne (id_commande, id_plat, quantite, prix_unitaire) VALUES
    (1, 1, 1, 2000),
    (1, 2, 2, 8000),
    (1, 3, 1, 2500),
    (2, 4, 2, 1000),
    (3, 1, 2, 2000),
    (3, 4, 1, 1000),
    (4, 2, 1, 8000),
    (4, 3, 2, 2500),
    (5, 1, 1, 2000),
    (6, 2, 2, 8000),
    (7, 1, 3, 2000),
    (7, 4, 2, 1000);
