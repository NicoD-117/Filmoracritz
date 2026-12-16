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
            'SELECT id, title FROM films WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result;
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
