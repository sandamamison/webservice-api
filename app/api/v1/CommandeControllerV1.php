<?php

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = CommandeModel::lister();
        $listemilamina = CommandePresenterV1::presenter($liste);
        Flight::json($listemilamina);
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
