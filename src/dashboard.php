<?php

function getStatistiques(PDO $pdo): array
{
    $sql = 'SELECT
                COUNT(*) AS nb_references,
                COALESCE(SUM(stock), 0) AS unites,
                COALESCE(SUM(stock * prix_vente), 0) AS valeur_stock
            FROM plante';

    $stats = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0) AS recettes
            FROM ligne_commande
            JOIN commande ON commande.id = ligne_commande.commande_id
            WHERE commande.statut = 'livrée'";

    $recettes = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    return [
        'references' => (int) $stats['nb_references'],
        'unites' => (int) $stats['unites'],
        'valeur_stock' => (float) $stats['valeur_stock'],
        'recettes' => (float) $recettes['recettes'],
    ];
}

function getPlantesCritiques(PDO $pdo): array
{
    $sql = 'SELECT id, nom, stock, seuil_alerte
            FROM plante
            WHERE stock <= seuil_alerte
            ORDER BY nom';

    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
