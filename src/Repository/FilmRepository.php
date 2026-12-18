<?php

namespace App\Repository;

use PDO;

class FilmRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $query = $this->pdo->prepare(
            'SELECT id, title FROM films ORDER BY title, id'
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT f.id, f.title,
                GROUP_CONCAT(c.nom ORDER BY c.nom SEPARATOR ', ') 
            AS categories
            FROM films f
            LEFT JOIN film_categories fc ON fc.film_id = f.id
            LEFT JOIN categories c ON c.id = fc.category_id
            WHERE f.id = :id
            GROUP BY f.id, f.title"
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result;
    }

    public function search(string $terme): array
    {
        // Les caractères % et _ saisis par l'utilisateur sont traités comme du texte normal
        $motif = '%' . addcslashes($terme, '%_\\') . '%';

        $query = $this->pdo->prepare(
            'SELECT f.id, f.title
             FROM films f
             WHERE f.title LIKE :terme_titre
                OR EXISTS (
                    SELECT 1
                    FROM film_categories fc
                    JOIN categories c ON c.id = fc.category_id
                    WHERE fc.film_id = f.id
                      AND c.nom LIKE :terme_categorie
                )
             ORDER BY f.title, f.id'
        );
        $query->bindValue(':terme_titre', $motif);
        $query->bindValue(':terme_categorie', $motif);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $title): bool
    {
        $query = $this->pdo->prepare(
            'INSERT INTO films (title) VALUES (:title)'
        );
        $query->bindValue(':title', $title);

        return $query->execute();
    }

    public function update(int $id, string $title): bool
    {
        $query = $this->pdo->prepare(
            'UPDATE films SET title = :title WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->bindValue(':title', $title);

        return $query->execute();
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM films WHERE id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        return $query->rowCount() > 0;
    }
}