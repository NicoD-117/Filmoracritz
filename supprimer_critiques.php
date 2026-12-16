<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/src/config/config.php";
require_once __DIR__ . "/src/database/pdo.php"; 
require_once __DIR__ . "/src/entite/user.php";

$pdo = \App\database\Database::getConnection();


$role = $_SESSION["user"]["role"] ?? $_SESSION["role"] ?? null;
if ($role !== "admin") {
    header("Location: admin.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $delete = $pdo->prepare("DELETE FROM critiques WHERE id = :id");
    $delete->bindValue(":id", (int) ($_POST["id"] ?? 0));
    $delete->execute();
}

// Retour à la page admin
header("Location: admin.php");
exit;