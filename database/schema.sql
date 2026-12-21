DROP TABLE IF EXISTS ligne_commande;

DROP TABLE IF EXISTS fournisseur_plante;

DROP TABLE IF EXISTS commande;

DROP TABLE IF EXISTS plante;

DROP TABLE IF EXISTS client;

DROP TABLE IF EXISTS fournisseur;

DROP TABLE IF EXISTS categorie;

CREATE TABLE
  categorie (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom varchar(100) UNIQUE NOT NULL
  );

CREATE TABLE
  plante (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom varchar(100) NOT NULL,
    prix_vente decimal(8, 2) NOT NULL CHECK (prix_vente > 0),
    stock int NOT NULL DEFAULT 0 CHECK (stock >= 0),
    seuil_alerte int NOT NULL DEFAULT 5 CHECK (seuil_alerte >= 0),
    categorie_id int NOT NULL
  );

CREATE TABLE
  fournisseur (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom varchar(100) NOT NULL,
    ville varchar(100) NOT NULL,
    telephone varchar(20) NOT NULL UNIQUE
  );

CREATE TABLE
  fournisseur_plante (
    fournisseur_id int,
    plante_id int,
    prix_achat decimal(8, 2) NOT NULL CHECK (prix_achat > 0),
    PRIMARY KEY (fournisseur_id, plante_id)
  );

CREATE TABLE
  client (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom varchar(100) NOT NULL,
    ville varchar(100) NOT NULL,
    telephone varchar(20) NOT NULL,
    email varchar(100) UNIQUE NOT NULL
  );

CREATE TABLE
  commande (
    id int PRIMARY KEY AUTO_INCREMENT,
    date_commande date NOT NULL,
    statut varchar(20) NOT NULL DEFAULT 'en attente' CHECK (statut IN ('en attente', 'livrée', 'annulée')),
    client_id int NOT NULL
  );

CREATE TABLE
  ligne_commande (
    commande_id int,
    plante_id int,
    quantite int NOT NULL CHECK (quantite >= 1),
    prix_unitaire decimal(8, 2) NOT NULL CHECK (prix_unitaire > 0),
    PRIMARY KEY (commande_id, plante_id)
  );

ALTER TABLE plante ADD FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE RESTRICT;

ALTER TABLE fournisseur_plante ADD FOREIGN KEY (fournisseur_id) REFERENCES fournisseur (id);

ALTER TABLE fournisseur_plante ADD FOREIGN KEY (plante_id) REFERENCES plante (id);

ALTER TABLE commande ADD FOREIGN KEY (client_id) REFERENCES client (id);

ALTER TABLE ligne_commande ADD FOREIGN KEY (commande_id) REFERENCES commande (id);

ALTER TABLE ligne_commande ADD FOREIGN KEY (plante_id) REFERENCES plante (id);
