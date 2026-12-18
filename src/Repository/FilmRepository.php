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
            'SELECT id, title, affiche FROM films ORDER BY title, id'
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT f.id, f.title, f.affiche,
                    GROUP_CONCAT(c.nom ORDER BY c.nom SEPARATOR ', ') AS categories
             FROM films f
             LEFT JOIN film_categories fc ON fc.film_id = f.id
             LEFT JOIN categories c ON c.id = fc.category_id
             WHERE f.id = :id
             GROUP BY f.id, f.title, f.affiche"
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
            'SELECT f.id, f.title, f.affiche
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

    /**
     * Adresse de l'affiche d'un film :
     * 1) adresse https enregistrée dans la colonne affiche ;
     * 2) sinon fichier local images/affiches/<nom> ;
     * 3) sinon image grise "Pas d'affiche".
     */
    public static function afficheUrl(array $film): string
    {
        $valeur = trim((string) ($film['affiche'] ?? ''));

        if ($valeur !== '') {
            // Lien d'une image sur Internet
            if (preg_match('#^https://#i', $valeur) && filter_var($valeur, FILTER_VALIDATE_URL)) {
                return $valeur;
            }

            // Fichier local
            $fichier = basename($valeur);
            $racine = dirname(__DIR__, 2) . '/';
            if (is_file($racine . 'images/affiches/' . $fichier)) {
                return 'images/affiches/' . $fichier;
            }
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400">'
             . '<rect width="100%" height="100%" fill="#dee2e6"/>'
             . '<text x="50%" y="50%" fill="#6c757d" font-size="32" font-family="Arial" '
             . 'text-anchor="middle" dominant-baseline="middle">Pas d\'affiche</text></svg>';

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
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