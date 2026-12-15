<?php

namespace models;

class CommandeModel
{
    public static function lister(): array
    {
        $pdo = \Flight::db();
        return $pdo->query('SELECT * FROM commandes ORDER BY id')
            ->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        // TODO : requête préparée, retourne null si absent
        $pdo = Flight::db();
        $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        // TODO : INSERT, retourne l'id créé
        $pdo = Flight::db();
        $stmt = $pdo->prepare('INSERT INTO commandes(client, montant, date_cmd) VALUES (?, ?, ?))');
        $stmt->execute([$data['client'], $data['montant'], $data['date_cmd']]);
        return $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        // TODO : UPDATE, retourne false si aucune ligne modifiée
        $pdo = Flight::db();
        $stmt = $pdo->prepare('UPDATE commandes SET client = ?, montant = ?, date = ? WHERE id = ?');
        $stmt->execute([$data['client'], $data['montant'], $data['date_cmd'], $data['id']]);
        return $stmt->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        // TODO : DELETE
        $pdo = Flight::db();
        $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}