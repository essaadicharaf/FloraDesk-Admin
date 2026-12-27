# FloraDesk Admin

Application web d'administration d'une pépinière, développée en **PHP 8 avec PDO, sans framework**, sur la base de données MySQL construite dans le Brief 1 « FloraDesk, la base de la pépinière ».

Projet réalisé dans le cadre du **Sprint 4 — Brief 2 « FloraDesk Admin »** à YouCode - UM6P (Maroc), campus de Safi.

## Fonctionnalités

- **Tableau de bord** : nombre de références, unités en stock, valeur du stock, recettes des commandes livrées et liste des plantes en stock critique — tous les chiffres sont calculés en SQL.
- **Liste des plantes** triée par nom, avec catégorie, prix de vente et stock ; le stock critique (`stock <= seuil_alerte`) est mis en évidence.
- **Recherche par nom et filtre par catégorie** (catégories chargées depuis la base de données), combinables.
- **Ajout d'une plante** avec validation côté serveur : nom, catégorie, prix, stock et seuil d'alerte obligatoires, prix strictement positif, stock et seuil positifs ou nuls. En cas d'erreur, le formulaire est réaffiché avec les messages d'erreur et les valeurs saisies.
- **Modification d'une plante** pré-remplie, avec la même validation.
- **Suppression d'une plante** avec confirmation, refusée avec un message clair si la plante figure déjà dans une commande.
- **Liste des commandes** : client, date, statut et total calculé en SQL, de la plus récente à la plus ancienne.
- **Détail d'une commande** : informations du client, plantes commandées, quantités, prix unitaires, sous-totaux et total.

Messages de confirmation et d'erreur affichés après chaque ajout, modification ou suppression.

## Sécurité

- Requêtes préparées PDO pour toutes les données venant de l'utilisateur.
- `htmlspecialchars` sur toutes les données affichées.
- Validation côté serveur, valeurs conservées en cas d'erreur.
- Modification et suppression uniquement en `POST`, jamais en `GET`.
- Redirection avec message de confirmation après chaque opération réussie.
- Aucun SQL dans le HTML : les fonctions d'accès aux données sont dans `src/`.

## Technologies

- PHP 8 (PDO, `pdo_mysql`)
- MySQL 8
- HTML / CSS avec Tailwind CSS (CDN)
- Docker / Docker Compose
- phpMyAdmin

## Installation

Prérequis : Docker Desktop installé et démarré.

1. Cloner le dépôt et se placer dans le dossier du projet :

   ```powershell
   git clone https://github.com/essaadicharaf/FloraDesk-Admin.git
   cd FloraDesk-Admin
   ```

2. Démarrer les services :

   ```powershell
   docker compose up -d --build
   ```

3. Créer la base de données et importer les données :
   - Ouvrir phpMyAdmin : <http://localhost:8081>
   - Créer une base nommée `floradesk` (interclassement `utf8mb4_general_ci`).
   - Sélectionner la base `floradesk`, onglet **Importer** : importer d'abord `database/schema.sql`, puis `database/data.sql`.

4. Ouvrir l'application : <http://localhost:8000>

Avec les données fournies, le tableau de bord affiche 16 références, 362 unités en stock, une valeur de stock de 22 766,00 DH, 1 872,00 DH de recettes (commandes livrées) et 3 plantes en stock critique.

Pour arrêter les services :

```powershell
docker compose down
```

## Structure du projet

```text
floradesk-admin/
├── index.php            # Tableau de bord, liste des plantes, formulaire ajout/modification
├── commandes.php        # Liste des commandes
├── commande.php         # Détail d'une commande
├── config.php           # Connexion PDO à la base de données
├── includes/
│   ├── header.php
│   └── footer.php
├── src/
│   ├── plantes.php      # Accès aux données : plantes
│   ├── categories.php   # Accès aux données : catégories
│   ├── commandes.php    # Accès aux données : commandes
│   └── dashboard.php    # Statistiques du tableau de bord (SQL)
├── database/
│   ├── schema.sql       # Structure de la base (Brief 1)
│   └── data.sql         # Données de départ (Brief 1)
├── docker-compose.yml
└── Dockerfile
```

## Auteur

Charaf Eddine Essaadi — Développeur Web Full-Stack, YouCode - UM6P (Maroc), campus de Safi.
