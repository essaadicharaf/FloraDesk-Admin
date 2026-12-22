<?php

$dsn = 'mysql:host=db;port=3306;dbname=floradesk;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', 'root', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo 'Impossible de se connecter à la base de données.';
    exit(1);
}
