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
