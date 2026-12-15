<?php

require __DIR__ . '/../vendor/autoload.php';

$db = new PDO('sqlite:' . __DIR__ . '/database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Création de la table
$db->exec(file_get_contents(__DIR__ . '/../database/init.sql'));

// Insertion des données
$db->exec(file_get_contents(__DIR__ . '/../database/seed.sql'));

echo "Base de données initialisée avec succès.\n";
