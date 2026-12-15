<?php 
declare(strict_types=1);

function liste_categories() {
    $dbPath = __DIR__ . '/../../data/shop.db';
    
    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->query('SELECT id, nom FROM categorie ORDER BY id ASC');

    return $stmt->fetchAll();
}