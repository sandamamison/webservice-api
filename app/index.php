<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/../vendor/autoload.php';

// Inclusion des fichiers de modèles et contrôleurs
require __DIR__ . '/models/CommandeModel.php';
require __DIR__ . '/api/v1/CommandeControllerV1.php';
require __DIR__ . '/api/Reponse.php';

// Connexion SQLite partagée
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/database.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Partie 0 / 1 - Route web existante avec affichage HTML
$afficherCommandes = function (): void {
    $commandes = CommandeModel::lister();
    $echapper = static fn (mixed $valeur): string =>
        htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');

    echo '<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des commandes</title>
</head>
<body>
    <h1>Liste des commandes</h1>
    <table>
        <thead>
            <tr><th>ID</th><th>Client</th><th>Montant</th><th>Statut</th><th>Date</th></tr>
        </thead>
        <tbody>';

    foreach ($commandes as $commande) {
        echo '<tr>
            <td>' . $echapper($commande['id']) . '</td>
            <td>' . $echapper($commande['client']) . '</td>
            <td>' . $echapper(number_format((int) $commande['montant'], 0, ',', ' ')) . ' Ar</td>
            <td>' . $echapper($commande['statut']) . '</td>
            <td>' . $echapper($commande['date_cmd']) . '</td>
        </tr>';
    }

    echo '</tbody>
    </table>
</body>
</html>';
};

Flight::route('GET /', $afficherCommandes);
Flight::route('GET /commandes', $afficherCommandes);

// Partie 2 - Charger les routes API
require __DIR__ . '/api/routes.php';

// Partie 3 - Handler 404 pour renvoyer du JSON sur les routes /api
Flight::map('notFound', function () {
    $url = Flight::request()->url;
    if (str_starts_with($url, '/apiv1') || str_starts_with($url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::response()->status(404);
        echo '<h1>404 Not Found</h1><p>La page demandée n\'existe pas.</p>';
    }
});

Flight::start();
