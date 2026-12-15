<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS etudiant');
$pdo->exec('CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);');
$st = $pdo->prepare('INSERT INTO categorie (nom) VALUES (?)');
foreach ([
    ['Men\'s'],
    ['Women\'s'],
    ['Kid\'s'],
] as $row) { $st->execute($row); }
echo "Base créée : database/app.sqlite\n";
                                    