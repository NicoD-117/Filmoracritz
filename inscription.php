<?php

use App\Database\pdo;

$errors = [];
$messages = [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $pseudo = $_POST['pseudo'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $pseudo = is_string($pseudo) ? trim($pseudo) : '';
    $email = is_string($email) ? trim($email) : '';

    if ($pseudo === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 ||
        !is_string($password) || $password === '' || strlen($password) > 72) {
        $errors[] = 'Vérifie les champs du formulaire.';
    } else {
        $pdoFile = __DIR__ . '/src/database/pdo.php';

        if (!is_file($pdoFile)) {
            $errors[] = 'Connexion à la base indisponible.';
        } else {
            try {
            require_once $pdoFile;
            $pdo = \App\database\Database::getConnection();
            $query = $pdo->prepare(
                'INSERT INTO users (pseudo, email, password)
                 VALUES (:pseudo, :email, :password)'
                );
            $query->bindValue(':pseudo', $pseudo);
            $query->bindValue(':email', $email);
            $query->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));

            if ($query->execute()) {
                    $messages[] = 'Inscription réussie.';
            } else {
            $errors[] = 'Impossible de créer le compte.';
                }
            } catch (RuntimeException | ValueError $e) {
            $errors[] = 'Impossible de créer le compte.';
        }
    }
    }
}
