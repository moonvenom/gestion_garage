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
(7, 'Carrosserie'),
(8, 'Éclairage'),
(9, 'Échappement');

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

INSERT INTO lieu (id, name, distance, frais) VALUES
(1, 'Antananarivo Centre', 0, 5000),
(2, 'Antananarivo Nord', 12, 7000),
(3, 'Antananarivo Sud', 18, 8000),
(4, 'Antsirabe', 170, 20000),
(5, 'Toamasina', 350, 35000);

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
),
(
    13,
    'MOT-REN-CLIO-COUR',
    'Kit courroie de distribution Renault Clio',
    'Kit complet (courroie, galets et tendeur) pour l''entretien du moteur Renault Clio.',
    275000,
    7,
    NULL,
    NULL,
    1
),
(
    14,
    'MOT-VW-GOLF-BOU',
    'Bougies d''allumage Volkswagen Golf (x4)',
    'Jeu de 4 bougies d''allumage pour Volkswagen Golf, pour un démarrage et une combustion optimaux.',
    96000,
    20,
    NULL,
    NULL,
    1
),
(
    15,
    'MOT-BMW-X5-POMPE',
    'Pompe à eau BMW X5',
    'Pompe à eau de qualité d''origine pour BMW X5, indispensable au refroidissement du moteur.',
    680000,
    3,
    NULL,
    NULL,
    1
),
(
    16,
    'MOT-TOY-CORO-ALTER',
    'Alternateur Toyota Corolla',
    'Alternateur reconditionné pour Toyota Corolla, garantissant la charge de la batterie.',
    890000,
    2,
    NULL,
    NULL,
    1
),
(
    17,
    'SUS-PEU-208-AV',
    'Amortisseur avant Peugeot 208',
    'Amortisseur avant pour Peugeot 208, pour un confort de conduite et une tenue de route optimales.',
    430000,
    6,
    NULL,
    NULL,
    2
),
(
    18,
    'SUS-VW-TIGU-AR',
    'Ressort de suspension arrière Volkswagen Tiguan',
    'Ressort de suspension arrière pour Volkswagen Tiguan, adapté aux charges familiales.',
    310000,
    5,
    NULL,
    NULL,
    2
),
(
    19,
    'SUS-AUDI-Q5-BRAS',
    'Bras de suspension Audi Q5',
    'Bras de suspension avant pour Audi Q5, avec silentblocs et rotule de qualité.',
    520000,
    4,
    NULL,
    NULL,
    2
),
(
    20,
    'PN-MER-GLC-235',
    'Pneu Mercedes GLC 235/55 R19',
    'Pneu premium pour SUV Mercedes GLC, alliant confort, silence et adhérence.',
    730000,
    9,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    21,
    'PN-AUDI-A4-245',
    'Pneu Audi A4 245/40 R18',
    'Pneu sport pour Audi A4, avec une excellente précision de conduite.',
    610000,
    7,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    22,
    'PN-REN-CLIO-195',
    'Pneu Renault Clio 195/55 R16',
    'Pneu polyvalent pour Renault Clio, économique et confortable en ville.',
    380000,
    12,
    '/assets/img/pneus-bmw-x5.jpg',
    NULL,
    3
),
(
    23,
    'FR-MB-C-AR',
    'Plaquettes de frein arrière Mercedes Classe C',
    'Jeu de plaquettes arrière pour Mercedes Classe C, avec une usure régulière.',
    215000,
    11,
    NULL,
    NULL,
    4
),
(
    24,
    'FR-AUDI-A4-DISQ',
    'Disque de frein avant Audi A4',
    'Disque de frein avant pour Audi A4, pour un freinage précis et endurant.',
    410000,
    6,
    NULL,
    NULL,
    4
),
(
    25,
    'FR-TOY-CORO-ETR',
    'Étrier de frein Toyota Corolla',
    'Étrier de frein pour Toyota Corolla, reconditionné et prêt à monter.',
    560000,
    3,
    NULL,
    NULL,
    4
),
(
    26,
    'FIL-MB-GLC-HUILE',
    'Filtre à huile Mercedes GLC',
    'Filtre à huile pour Mercedes GLC, à remplacer à chaque vidange.',
    52000,
    28,
    NULL,
    NULL,
    5
),
(
    27,
    'FIL-PEU-3008-GAS',
    'Filtre à gasoil Peugeot 3008',
    'Filtre à gasoil pour Peugeot 3008, protège le circuit d''injection.',
    78000,
    18,
    NULL,
    NULL,
    5
),
(
    28,
    'FIL-REN-CAPT-AIR',
    'Filtre à air Renault Captur',
    'Filtre à air pour Renault Captur, pour une meilleure respiration du moteur.',
    58000,
    22,
    NULL,
    NULL,
    5
),
(
    29,
    'JN-17-VW',
    'Jante 17 pouces Volkswagen',
    'Jante en alliage 17 pouces pour Volkswagen Golf et Tiguan, design sobre et sportif.',
    780000,
    5,
    NULL,
    NULL,
    6
),
(
    30,
    'JN-20-AUDI',
    'Jante 20 pouces Audi',
    'Jante en alliage 20 pouces pour Audi A4 et Q5, finition bicolore.',
    1450000,
    3,
    NULL,
    NULL,
    6
),
(
    31,
    'CAR-BMW-SERIE3-PC',
    'Pare-chocs avant BMW Série 3',
    'Pare-chocs avant pour BMW Série 3, apprêté et prêt à peindre.',
    980000,
    2,
    NULL,
    NULL,
    7
),
(
    32,
    'CAR-MB-GLC-RET',
    'Rétroviseur gauche Mercedes GLC',
    'Rétroviseur extérieur gauche pour Mercedes GLC, avec clignotant intégré.',
    510000,
    4,
    NULL,
    NULL,
    7
),
(
    33,
    'CAR-TOY-HILUX-BAR',
    'Barre de protection Toyota Hilux',
    'Barre de protection avant en acier pour Toyota Hilux, robuste et résistante.',
    620000,
    3,
    NULL,
    NULL,
    7
),
(
    34,
    'ECL-AUDI-A4-PHA',
    'Phare avant LED Audi A4',
    'Phare avant LED pour Audi A4, avec feux de jour intégrés.',
    1250000,
    2,
    NULL,
    NULL,
    8
),
(
    35,
    'ECL-VW-GOLF-FEU',
    'Feu arrière Volkswagen Golf',
    'Feu arrière pour Volkswagen Golf, homologué et prêt à monter.',
    340000,
    6,
    NULL,
    NULL,
    8
),
(
    36,
    'ECH-PEU-208-SIL',
    'Silencieux d''échappement Peugeot 208',
    'Silencieux arrière pour Peugeot 208, en acier inoxydable.',
    390000,
    4,
    NULL,
    NULL,
    9
),
(
    37,
    'ECH-BMW-X5-CAT',
    'Catalyseur BMW X5',
    'Catalyseur pour BMW X5, conforme aux normes antipollution.',
    1650000,
    2,
    NULL,
    NULL,
    9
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
(12, 4),
(13, 11),
(14, 13),
(15, 1),
(16, 7),
(17, 9),
(18, 14),
(19, 6),
(20, 4),
(21, 5),
(22, 11),
(23, 3),
(24, 5),
(25, 7),
(26, 4),
(27, 10),
(28, 12),
(29, 13),
(29, 14),
(30, 5),
(30, 6),
(31, 2),
(32, 4),
(33, 8),
(34, 5),
(35, 13),
(36, 9),
(37, 1);

-- =====================================
-- COMMANDE DE DEMONSTRATION
-- =====================================

INSERT INTO commande (id, user_id, lieu_id, date_commande, status, total) VALUES
(1, 1, 2, DATETIME('now'), 'en attente', 1952000),
(2, 1, 1, DATETIME('now', '-20 days'), 'livrée', 160000),
(3, 4, 3, DATETIME('now', '-5 days'), 'en préparation', 732000);

INSERT INTO ligne_commande (id, commande_id, piece_id, quantity, prix_unitaire) VALUES
(1, 1, 1, 2, 850000),
(2, 1, 4, 1, 245000),
(3, 2, 7, 2, 45000),
(4, 2, 8, 1, 65000),
(5, 3, 2, 1, 620000),
(6, 3, 26, 2, 52000);

INSERT INTO livraison (id, commande_id, date_livraison, frais, status) VALUES
(1, 1, DATE('now', '+2 days'), 7000, 'en attente'),
(2, 2, DATE('now', '-12 days'), 5000, 'livrée'),
(3, 3, DATE('now', '+3 days'), 8000, 'en attente');

INSERT INTO paiement (id, commande_id, date_paiement, montant, status) VALUES
(1, 1, NULL, 1952000, 'non payé'),
(2, 2, DATETIME('now', '-20 days'), 160000, 'payé'),
(3, 3, NULL, 732000, 'non payé');

INSERT INTO facture (id, commande_id, date_facture, montant_total) VALUES
(1, 1, DATETIME('now'), 1952000),
(2, 2, DATETIME('now', '-20 days'), 160000),
(3, 3, DATETIME('now', '-5 days'), 732000);

INSERT INTO historique (id, user_id, commande_id, action, date_action) VALUES
(1, 1, 1, 'Commande créée', DATETIME('now')),
(2, 1, 2, 'Commande créée', DATETIME('now', '-20 days')),
(3, 1, 2, 'Statut de la commande : livrée', DATETIME('now', '-12 days')),
(4, 4, 3, 'Commande créée', DATETIME('now', '-5 days'));
