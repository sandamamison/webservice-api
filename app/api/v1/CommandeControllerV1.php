<?php

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = CommandeModel::lister();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver($id);
        if ($commande === null) {
            Flight::json(['erreur' => 'Commande non trouvée'], 404);
            return;
        }
        Flight::json($commande);
    }
}
