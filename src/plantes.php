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
