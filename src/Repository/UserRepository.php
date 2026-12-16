<?php

namespace App\Repository;

use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $query = $this->pdo->prepare(
            'SELECT id, pseudo, email, role FROM users ORDER BY id'
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, pseudo, email, role FROM users WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result === false ? null : $result;
    }

    public function create(string $pseudo, string $email, string $password): bool
    {
        $query = $this->pdo->prepare(
            'INSERT INTO users (pseudo, email, password) VALUES (:pseudo, :email, :password)'
        );
        $query->bindValue(':pseudo', $pseudo);
        $query->bindValue(':email', $email);
        $query->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));

        return $query->execute();
    }

    public function update(int $id, string $pseudo, string $email): bool
    {
        $query = $this->pdo->prepare(
            'UPDATE users SET pseudo = :pseudo, email = :email WHERE id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->bindValue(':pseudo', $pseudo);
        $query->bindValue(':email', $email);

        return $query->execute();
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        return $query->rowCount() > 0;
    }

    public function verifyPassword(string $email, string $password): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT id, pseudo, email, role, password FROM users WHERE email = :email'
        );
        $query->bindValue(':email', $email);
        $query->execute();

        $user = $query->fetch(PDO::FETCH_ASSOC);
        if ($user === false || !password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);
        return $user;
    }
}
