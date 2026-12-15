<?php

class CommandeModel
{
    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $pdo = Flight::db();
        $sql = 'SELECT * FROM commandes ORDER BY id';
        $params = [];

        if ($statut !== null) {
            $sql .= ' AND statut = :statut';
            $params['statut'] = $statut;
        }

        if ($limite !== null) {
            $sql .= ' LIMIT :limite';
            $params['limite'] = $limite;
        }

        if ($decalage !== 0) {
            $sql .= ' OFFSET :decalage';
            $params['decalage'] = $decalage;
        }

        return $pdo->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        $sql = 'SELECT COUNT(*) FROM commandes';
        $params = [];

        if ($statut !== null) {
            $sql .= ' WHERE statut = :statut';
            $params['statut'] = $statut;
        }

        return (int) $pdo->query($sql, $params)->fetchColumn();
    }

    public static function trouver(int $id): ?array
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public static function creer(array $data): int
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('INSERT INTO commandes (client, montant, statut, date_cmd) VALUES (:client, :montant, :statut, :date_cmd)');
        $stmt->execute([
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd']
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('UPDATE commandes SET client = :client, montant = :montant, statut = :statut, date_cmd = :date_cmd WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd']
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
