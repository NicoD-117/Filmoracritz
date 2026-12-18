<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/src/config/config.php';

if (!isset($pdo) || !$pdo instanceof PDO) {
    if (isset($conn) && $conn instanceof PDO) {
        $pdo = $conn;
    } else {
        http_response_code(500);
        exit('Connexion à la base de données indisponible.');
    }
}

// Sécurité : seul l'admin peut épingler
// (adapte $_SESSION['user']['role'] à ce que ton loginUser() enregistre)
if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('Accès refusé.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // 1 - epingle : si c'était 0 ça devient 1, si c'était 1 ça devient 0
    $query = $pdo->prepare('UPDATE critiques SET epingle = 1 - epingle WHERE id = :id');
    $query->bindValue(':id', (int) $_POST['id'], PDO::PARAM_INT);
    $query->execute();
}

header('Location: admin.php');
exit;
