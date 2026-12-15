<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/models/CommandeModel.php';

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

$afficherCommandes = function (): void {
    $commandes = \models\CommandeModel::lister();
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
// TODO Partie 2+ : charger api/routes.php et configurer Flight::map('notFound', ...)

Flight::start();