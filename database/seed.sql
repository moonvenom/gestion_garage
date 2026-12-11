-- =====================================
-- ROLES PAR DEFAUT
-- =====================================

INSERT INTO role (id, name) VALUES
(1, 'admin'),
(2, 'gestionnaire'),
(3, 'client');

-- =====================================
-- CATEGORIES
-- =====================================

INSERT INTO categorie (id, name) VALUES
(1, 'Moteur'),
(2, 'Suspension'),
(3, 'Pneumatique'),
(4, 'Freinage'),
(5, 'Filtration'),
(6, 'Jantes'),
(7, 'Carrosserie');

-- =====================================
-- MARQUES ET MODELES
-- =====================================

INSERT INTO marque (id, name) VALUES
(1, 'BMW'),
(2, 'Mercedes-Benz'),
(3, 'Audi'),
(4, 'Toyota'),
(5, 'Peugeot'),
(6, 'Renault'),
(7, 'Volkswagen');

INSERT INTO modele (id, name, marque_id) VALUES
(1, 'X5', 1),
(2, 'Série 3', 1),
(3, 'Classe C', 2),
(4, 'GLC', 2),
(5, 'A4', 3),
(6, 'Q5', 3),
(7, 'Corolla', 4),
(8, 'Hilux', 4),
(9, '208', 5),
(10, '3008', 5),
(11, 'Clio', 6),
(12, 'Captur', 6),
(13, 'Golf', 7),
(14, 'Tiguan', 7);

-- =====================================
-- LIEUX DE LIVRAISON
-- =====================================

INSERT INTO lieu (id, name, distance) VALUES
(1, 'Antananarivo Centre', 0),
(2, 'Antananarivo Nord', 12),
(3, 'Antananarivo Sud', 18),
(4, 'Antsirabe', 170),
(5, 'Toamasina', 350);

-- =====================================
-- COMPTES DE DEMONSTRATION
-- Mots de passe en clair (documentation uniquement) :
--   client@madapiece.test       / Client1234
--   client2@madapiece.test      / Client1234
--   gestionnaire@madapiece.test / Gestion1234
--   admin@madapiece.test        / Admin1234
-- =====================================

INSERT INTO utilisateur (id, email, password, prenom, number, role_id) VALUES
(
    1,
    'client@madapiece.test',
    '$2y$10$STGnRhuCmv4Kpa4JXLRIJ.CGarVEDSwhy6EnwFiq2xbTcf3LXr4yy',
    'Client',
    NULL,
    3
),
(
    2,
    'gestionnaire@madapiece.test',
    '$2y$10$EZF0rbfwu.FNy1k/TtmPweJPZgufWmQVxDZ4Fp8seqFUbVjAGk3ca',
    'Gestionnaire',
    NULL,
    2
),
(
    3,
    'admin@madapiece.test',
    '$2y$10$8.mtU.2ak3S4smX2tjNAe.DhErGL79l/LOK5jWPYQ8XhrYTKEV9fe',
    'Admin',
    NULL,
    1
),
(
    4,
    'client2@madapiece.test',
    '$2y$10$STGnRhuCmv4Kpa4JXLRIJ.CGarVEDSwhy6EnwFiq2xbTcf3LXr4yy',
    'Miora',
    '0340000000',
    3
);

-- =====================================
-- PIECES AUTOMOBILES
-- =====================================

INSERT INTO piece (id, reference, name, description, price, quantity, image, photo, categorie_id) VALUES
(
    1,
    'PN-BMW-X5-315',
    'Pneus BMW X5 315/40 R21',
    'Pneus haute performance adaptés au poids et aux performances du BMW X5. Excellente adhérence sur route sèche et mouillée.',
    850000,
    12,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    2,
    'PN-MIC-225',
    'Pneu Michelin Pilot Sport 4 225/45 R18',
    'Pneu sport polyvalent pour berlines et compactes, avec un freinage efficace et une bonne tenue de route.',
    620000,
    8,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    3,
    'JN-19-5B',
    'Jante alliage 19 pouces 5 branches',
    'Jante en alliage léger au design 5 branches, idéale pour améliorer le look et la légèreté du véhicule.',
    1250000,
    4,
    NULL,
    NULL,
    6
),
(
    4,
    'FR-BMW-X5-AV',
    'Plaquettes de frein avant BMW X5',
    'Jeu de plaquettes de frein avant pour BMW X5, offrant un freinage stable et silencieux.',
    245000,
    15,
    NULL,
    NULL,
    4
),
(
    5,
    'FR-DISQ-320',
    'Disque de frein ventilé 320 mm',
    'Disque de frein ventilé de 320 mm pour une meilleure dissipation de la chaleur.',
    380000,
    6,
    NULL,
    NULL,
    4
),
(
    6,
    'SUS-MB-C-AV',
    'Amortisseur avant Mercedes Classe C',
    'Amortisseur avant pour Mercedes Classe C, conçu pour le confort et la stabilité.',
    720000,
    4,
    NULL,
    NULL,
    2
),
(
    7,
    'FIL-BMW-HUILE',
    'Filtre à huile BMW',
    'Filtre à huile d''origine pour moteurs BMW, à remplacer à chaque vidange.',
    45000,
    30,
    NULL,
    NULL,
    5
),
(
    8,
    'FIL-AUDI-AIR',
    'Filtre à air Audi A4',
    'Filtre à air pour Audi A4, garantissant une filtration optimale du moteur.',
    65000,
    25,
    NULL,
    NULL,
    5
),
(
    9,
    'MOT-TOY-COUR',
    'Courroie de distribution Toyota Hilux',
    'Courroie de distribution renforcée pour Toyota Hilux, pour un entretien fiable.',
    320000,
    5,
    NULL,
    NULL,
    1
),
(
    10,
    'CAR-PEU-3008-RT',
    'Rétroviseur droit Peugeot 3008',
    'Rétroviseur extérieur droit pour Peugeot 3008, avec coque apprêtée.',
    480000,
    3,
    NULL,
    NULL,
    7
),
(
    11,
    'PN-TOY-HILUX-265',
    'Pneu Toyota Hilux 265/65 R17',
    'Pneu tout-terrain pour Toyota Hilux, adapté aux routes difficiles.',
    540000,
    10,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    12,
    'JN-18-MB',
    'Jante 18 pouces Mercedes',
    'Jante en alliage pour Mercedes, design élégant et résistant.',
    950000,
    4,
    NULL,
    NULL,
    6
);

-- =====================================
-- COMPATIBILITES PIECES / MODELES
-- =====================================

INSERT INTO compatibilite (piece_id, modele_id) VALUES
(1, 1),
(2, 1),
(3, 1),
(3, 4),
(4, 1),
(5, 1),
(6, 3),
(7, 1),
(7, 2),
(8, 5),
(9, 8),
(10, 10),
(11, 8),
(12, 3),
(12, 4);

-- =====================================
-- COMMANDE DE DEMONSTRATION
-- =====================================

INSERT INTO commande (id, user_id, lieu_id, date_commande, status, total) VALUES
(1, 1, 2, DATETIME('now'), 'en attente', 1945000);

INSERT INTO ligne_commande (id, commande_id, piece_id, quantity, prix_unitaire) VALUES
(1, 1, 1, 2, 850000),
(2, 1, 4, 1, 245000);

INSERT INTO livraison (id, commande_id, date_livraison, frais, status) VALUES
(1, 1, DATE('now', '+14 days'), 12000, 'en attente');

INSERT INTO paiement (id, commande_id, date_paiement, montant, status) VALUES
(1, 1, NULL, 1957000, 'non payé');

INSERT INTO facture (id, commande_id, date_facture, montant_total) VALUES
(1, 1, DATETIME('now'), 1957000);

INSERT INTO historique (id, user_id, commande_id, action, date_action) VALUES
(1, 1, 1, 'Commande créée', DATETIME('now'));
