INSERT INTO
  categorie (nom)
VALUES
  ("Aromatique"),
  ("Plante d'intérieur"),
  ("Arbre fruitier"),
  ("Succulente"),
  ("Plante ornementale");

INSERT INTO
  plante (
    nom,
    prix_vente,
    stock,
    seuil_alerte,
    categorie_id
  )
VALUES
  ("Menthe Verte", 15.5, 52, 0, 1),
  ("Menthe Poivrée", 120, 100, 4, 1),
  ("Basilic Grand Vert", 10, 80, 10, 1),
  ("Romarin Officinal", 12.0, 10, 6, 1),
  ('Monstera deliciosa', 150.00, 8, 3, 2),
  ('Ficus elastica', 95.00, 2, 4, 2),
  ('Pothos doré', 45.00, 18, 5, 2),
  ('Spathiphyllum', 65.00, 11, 4, 2),
  ('Citronnier 4 saisons', 180.00, 7, 3, 3),
  ('Olivier ornemental', 220.00, 3, 3, 3),
  ('Figuier commun', 140.00, 9, 3, 3),
  ('Grenadier nain', 130.00, 6, 2, 3),
  ('Aloe vera', 30.00, 25, 6, 4),
  ('Cactus cierge', 45.00, 14, 5, 4),
  ('Echeveria elegans', 25.00, 5, 5, 4),
  ('Jasmin étoilé', 55.00, 12, 4, 2);

-- fournisseur
INSERT INTO
  fournisseur (nom, ville, telephone)
VALUES
  ('Pépinière Atlas', "safi", "0606060606"),
  ('Jardins du Nord', "rabat", "0607080901"),
  ('Safi Plantes', "safi", "060102030405"),
  ('Tanger Vert', "tanger", "06055442233"),
  ('Casa Flora', "casablanca", "0621354645"),
  ('Fès Pépinière', "fes", "0612354678");

-- client
INSERT INTO
  client (nom, ville, telephone, email)
VALUES
  (
    'Yasmine El Amrani',
    'safi',
    '0600000001',
    'cl1@email.com'
  ),
  (
    'Omar Benali',
    'fes',
    '0600000002',
    'cl2@email.com'
  ),
  (
    'Salma Idrissi',
    'rabat',
    '0600000003',
    'cl3@email.com'
  ),
  (
    'Karim Tazi',
    'casablanca',
    '0600000004',
    'cl4@email.com'
  ),
  (
    'Nadia Berrada',
    'marrakech',
    '0600000005',
    'cl5@email.com'
  ),
  (
    'Hamza Alaoui',
    'agadir',
    '0600000006',
    'cl6@email.com'
  ),
  (
    'Lina Mansouri',
    'tanger',
    '0600000007',
    'cl7@email.com'
  ),
  (
    'Reda Chraibi',
    'meknes',
    '0600000008',
    'cl8@email.com'
  ),
  (
    'Sara Benali',
    'oujda',
    '0600000009',
    'cl9@email.com'
  ),
  (
    'Adam El Fassi',
    'kenitra',
    '0600000010',
    'cl10@email.com'
  );

-- commande
INSERT INTO
  commande (date_commande, statut, client_id)
VALUES
  ('2026-11-02', 'livrée', 1),
  ('2026-11-05', 'livrée', 2),
  ('2026-11-10', 'livrée', 1),
  ('2026-11-14', 'annulée', 3),
  ('2026-11-18', 'livrée', 4),
  ('2026-11-22', 'en attente', 5),
  ('2026-11-27', 'livrée', 2),
  ('2026-12-01', 'livrée', 6),
  ('2026-12-08', 'en attente', 7),
  ('2026-12-12', 'en attente', 1);

-- fournisseur_plante
INSERT INTO
  fournisseur_plante (fournisseur_id, plante_id, prix_achat)
VALUES
  (1, 1, 8.00),
  (1, 2, 65.00),
  (1, 3, 5.00),
  (1, 4, 6.50),
  (2, 5, 90.00),
  (2, 6, 55.00),
  (2, 7, 25.00),
  (2, 8, 38.00),
  (3, 9, 110.00),
  (3, 10, 140.00),
  (3, 11, 85.00),
  (3, 12, 75.00),
  (4, 13, 15.00),
  (4, 14, 24.00),
  (4, 15, 12.00),
  (5, 1, 7.50),
  (6, 5, 88.00);

-- ligne_commande
INSERT INTO
  ligne_commande (commande_id, plante_id, quantite, prix_unitaire)
VALUES
  (1, 1, 4, 15.50),
  (1, 5, 1, 150.00),
  (2, 9, 2, 180.00),
  (2, 13, 3, 30.00),
  (3, 2, 2, 120.00),
  (3, 4, 5, 12.00),
  (4, 6, 1, 95.00),
  (5, 10, 1, 220.00),
  (5, 14, 2, 45.00),
  (6, 7, 3, 45.00),
  (7, 11, 2, 140.00),
  (7, 3, 6, 10.00),
  (8, 8, 2, 65.00),
  (8, 12, 1, 130.00),
  (9, 15, 4, 25.00),
  (10, 1, 10, 15.50),
  (10, 13, 2, 30.00);
