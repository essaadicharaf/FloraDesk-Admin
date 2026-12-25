<?php

function getCommandes(PDO $pdo): array
{
    $sql = 'SELECT
                commande.id,
                commande.date_commande,
                commande.statut,
                client.nom AS client,
                COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0) AS total
            FROM commande
            JOIN client ON client.id = commande.client_id
            LEFT JOIN ligne_commande ON ligne_commande.commande_id = commande.id
            GROUP BY commande.id, commande.date_commande, commande.statut, client.nom
            ORDER BY commande.date_commande DESC, commande.id DESC';

    $req = $pdo->query($sql);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
function getCommandeById(PDO $pdo, int $id): ?array
{
    $sql = 'SELECT
                commande.id,
                commande.date_commande,
                commande.statut,
                client.nom AS client,
                client.ville,
                client.telephone,
                client.email
            FROM commande
            JOIN client ON client.id = commande.client_id
            WHERE commande.id = :id';

    $req = $pdo->prepare($sql);
    $req->execute(['id' => $id]);

    $commande = $req->fetch(PDO::FETCH_ASSOC);

    return $commande === false ? null : $commande;
}

function getLignesCommande(PDO $pdo, int $commandeId): array
{
    $sql = 'SELECT
                plante.nom AS plante,
                ligne_commande.quantite,
                ligne_commande.prix_unitaire,
                ligne_commande.quantite * ligne_commande.prix_unitaire AS sous_total
            FROM ligne_commande
            JOIN plante ON plante.id = ligne_commande.plante_id
            WHERE ligne_commande.commande_id = :commande_id
            ORDER BY plante.nom';

    $req = $pdo->prepare($sql);
    $req->execute(['commande_id' => $commandeId]);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
