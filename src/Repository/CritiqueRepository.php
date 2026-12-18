<?php

namespace App\Repository;

use PDO;

class CritiqueRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $query = $this->pdo->prepare(
            'SELECT c.id, c.titre, f.title AS film
             FROM critiques as c
             JOIN films as f ON f.id = c.film_id
             ORDER BY c.created_at DESC, c.id DESC'
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT c.titre, c.contenu, c.note, c.created_at, f.title AS film, u.pseudo
             FROM critiques as c
             JOIN films f ON f.id = c.film_id
             JOIN users u ON u.id = c.user_id
             WHERE c.id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $critique = $query->fetch(PDO::FETCH_ASSOC);

        return $critique === false ? null : $critique;
    }

    public function findByFilmId(int $filmId): array
    {
        $query = $this->pdo->prepare(
            'SELECT c.id, c.titre, c.contenu, c.note, c.created_at, u.pseudo
             FROM critiques c
             JOIN users u ON u.id = c.user_id
             WHERE c.film_id = :film_id
             ORDER BY c.created_at DESC, c.id DESC'
        );
        $query->bindValue(':film_id', $filmId, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $filmId, int $userId, string $titre, string $contenu, int $note): int
    {
        $query = $this->pdo->prepare(
            'INSERT INTO critiques (titre, contenu, note, user_id, film_id, created_at, updated_at)
             VALUES (:titre, :contenu, :note, :user_id, :film_id, NOW(), NOW())'
        );
        $query->execute([
            ':titre'   => $titre,
            ':contenu' => $contenu,
            ':note'    => $note,
            ':user_id' => $userId,
            ':film_id' => $filmId,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}