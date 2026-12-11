
PRAGMA foreign_keys = ON;

-- =====================================
-- 1. ROLES ET UTILISATEURS
-- =====================================

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    number TEXT NOT NULL,
    photo TEXT,
    role_id INTEGER NOT NULL,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

INSERT INTO role (name) VALUES
('admin'),
('gestionnaire'),
('client');

-- =====================================
-- 2. VEHICULES
-- =====================================

CREATE TABLE marque (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE modele (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    marque_id INTEGER NOT NULL,
    FOREIGN KEY (marque_id) REFERENCES marque(id),
    UNIQUE(name, marque_id)
);

-- =====================================
-- 3. CATEGORIES
-- =====================================

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

INSERT INTO categorie (name) VALUES
('Moteur'),
('Suspension'),
('Pneumatique');

-- =====================================
-- 4. PIECES AUTOMOBILES
-- =====================================

CREATE TABLE piece (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL CHECK(price >= 0),
    quantity INTEGER NOT NULL DEFAULT 0 CHECK(quantity >= 0),
    image TEXT,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

-- =====================================
-- 5. COMPATIBILITES PIECES / MODELES
-- =====================================

CREATE TABLE compatibilite (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    piece_id INTEGER NOT NULL,
    modele_id INTEGER NOT NULL,
    FOREIGN KEY (piece_id) REFERENCES piece(id),
    FOREIGN KEY (modele_id) REFERENCES modele(id),
    UNIQUE(piece_id, modele_id)
);

-- =====================================
-- 6. LIEUX DE LIVRAISON
-- =====================================

CREATE TABLE lieu (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    distance REAL NOT NULL CHECK(distance >= 0)
);

-- =====================================
-- 7. PANIER
-- =====================================

CREATE TABLE panier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES utilisateur(id)
);

CREATE TABLE ligne_panier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    panier_id INTEGER NOT NULL,
    piece_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL CHECK(quantity > 0),
    FOREIGN KEY (panier_id) REFERENCES panier(id),
    FOREIGN KEY (piece_id) REFERENCES piece(id),
    UNIQUE(panier_id, piece_id)
);

-- =====================================
-- 8. COMMANDES
-- =====================================

CREATE TABLE commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    lieu_id INTEGER NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    status TEXT NOT NULL DEFAULT 'en attente',
    total REAL NOT NULL CHECK(total >= 0),
    FOREIGN KEY (user_id) REFERENCES utilisateur(id),
    FOREIGN KEY (lieu_id) REFERENCES lieu(id)
);

CREATE TABLE ligne_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    piece_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL CHECK(quantity > 0),
    prix_unitaire REAL NOT NULL CHECK(prix_unitaire >= 0),
    FOREIGN KEY (commande_id) REFERENCES commande(id),
    FOREIGN KEY (piece_id) REFERENCES piece(id)
);

-- =====================================
-- 9. LIVRAISON
-- =====================================

CREATE TABLE livraison (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL UNIQUE,
    date_livraison DATE,
    frais REAL NOT NULL DEFAULT 0,
    status TEXT NOT NULL DEFAULT 'en attente',
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);

-- =====================================
-- 10. PAIEMENT
-- =====================================

CREATE TABLE paiement (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL UNIQUE,
    date_paiement DATETIME,
    montant REAL NOT NULL CHECK(montant >= 0),
    status TEXT NOT NULL DEFAULT 'non payé',
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);

-- =====================================
-- 11. FACTURES
-- =====================================

CREATE TABLE facture (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL UNIQUE,
    date_facture DATETIME DEFAULT CURRENT_TIMESTAMP,
    montant_total REAL NOT NULL CHECK(montant_total >= 0),
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);

-- =====================================
-- 12. HISTORIQUE DES ACTIONS
-- =====================================

CREATE TABLE historique (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    commande_id INTEGER,
    action TEXT NOT NULL,
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES utilisateur(id),
    FOREIGN KEY (commande_id) REFERENCES commande(id)
);
