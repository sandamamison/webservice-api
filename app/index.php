<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/../vendor/autoload.php';

// Inclusion des fichiers de modèles et contrôleurs
require __DIR__ . '/models/CommandeModel.php';
require __DIR__ . '/api/v1/CommandeControllerV1.php';

// Connexion SQLite partagée
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/database.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Partie 2 - Charger les routes API
require __DIR__ . '/api/routes.php';

// Partie 0 / 1 - Route web existante
Flight::route('GET /commandes', function (): void {
    echo '<h1>Commandes</h1>';
});

Flight::start();
