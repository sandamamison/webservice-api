<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php'; // ou __DIR__ . '/vendor/autoload.php' selon ton dossier

// Connexion SQLite partagée (à activer dès la Partie 1)
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/database.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// TODO Partie 0 / 1 : route web existante (ex. GET /commandes)
Flight::route('GET /commandes', function (): void {
    echo '<h1>Commandes</h1>';
});
// TODO Partie 2+ : charger api/routes.php et configurer Flight::map('notFound', ...)

Flight::start();