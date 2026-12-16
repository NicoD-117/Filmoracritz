<?php

namespace App\Repository;

use PDO;

class CategorieRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $query = $this->pdo->prepare(
            'SELECT id, nom FROM categories ORDER BY nom, id'
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, nom FROM categories WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result;
    }

    public function create(string $nom): bool
    {
        $query = $this->pdo->prepare(
            'INSERT INTO categories (nom) VALUES (:nom)'
        );
        $query->bindValue(':nom', $nom);

        return $query->execute();
    }

    public function update(int $id, string $nom): bool
    {
        $query = $this->pdo->prepare(
            'UPDATE categories SET nom = :nom WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->bindValue(':nom', $nom);

        return $query->execute();
    }
}
