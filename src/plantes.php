<?php

function getPlantes(PDO $pdo): array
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
    ORDER BY plante.nom ASC';

    $req = $pdo->query($sql);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
