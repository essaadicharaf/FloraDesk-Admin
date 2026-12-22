<?php

function getCategories(PDO $pdo): array
{
    $req = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom');

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
