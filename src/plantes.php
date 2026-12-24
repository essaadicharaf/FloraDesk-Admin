<?php

function getPlantes(PDO $pdo, string $recherche = '', ?int $categorieId = null): array
{
    $sql = 'SELECT
        plante.id,
        plante.nom,
        categorie.nom AS categorie,
        plante.prix_vente,
        plante.stock,
        plante.seuil_alerte
    FROM plante
    JOIN categorie ON plante.categorie_id = categorie.id
    WHERE 1 = 1';

    $params = [];

    if ($recherche !== '') {
        $sql .= ' AND plante.nom LIKE :recherche';
        $params['recherche'] = '%' . $recherche . '%';
    }

    if ($categorieId !== null) {
        $sql .= ' AND plante.categorie_id = :categorie_id';
        $params['categorie_id'] = $categorieId;
    }

    $sql .= ' ORDER BY plante.nom ASC';

    $req = $pdo->prepare($sql);
    $req->execute($params);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
function ajouterPlante(
    PDO $pdo,
    string $nom,
    float $prixVente,
    int $stock,
    int $seuilAlerte,
    int $categorieId
): void {
    $sql = 'INSERT INTO plante (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES (:nom, :prix_vente, :stock, :seuil_alerte, :categorie_id)';

    $req = $pdo->prepare($sql);
    $req->execute([
        'nom' => $nom,
        'prix_vente' => $prixVente,
        'stock' => $stock,
        'seuil_alerte' => $seuilAlerte,
        'categorie_id' => $categorieId,
    ]);
}

function getPlanteById(PDO $pdo, int $id): ?array
{
    $req = $pdo->prepare(
        'SELECT id, nom, prix_vente, stock, seuil_alerte, categorie_id
         FROM plante
         WHERE id = :id'
    );
    $req->execute(['id' => $id]);

    $plante = $req->fetch(PDO::FETCH_ASSOC);

    return $plante === false ? null : $plante;
}

function modifierPlante(
    PDO $pdo,
    int $id,
    string $nom,
    float $prixVente,
    int $stock,
    int $seuilAlerte,
    int $categorieId
): void {
    $sql = 'UPDATE plante
            SET nom = :nom,
                prix_vente = :prix_vente,
                stock = :stock,
                seuil_alerte = :seuil_alerte,
                categorie_id = :categorie_id
            WHERE id = :id';

    $req = $pdo->prepare($sql);
    $req->execute([
        'id' => $id,
        'nom' => $nom,
        'prix_vente' => $prixVente,
        'stock' => $stock,
        'seuil_alerte' => $seuilAlerte,
        'categorie_id' => $categorieId,
    ]);
}

function planteEstCommandee(PDO $pdo, int $id): bool
{
    $req = $pdo->prepare(
        'SELECT COUNT(*) FROM ligne_commande WHERE plante_id = :id'
    );
    $req->execute(['id' => $id]);

    return (int) $req->fetchColumn() > 0;
}

function supprimerPlante(PDO $pdo, int $id): void
{
    $req = $pdo->prepare('DELETE FROM plante WHERE id = :id');
    $req->execute(['id' => $id]);
}
