<?php

    function loginUser(PDO $pdo, string $email, string $password): bool
{

$query = $pdo->prepare("SELECT * FROM users WHERE email = :email");

$query->bindvalue(":email", $email);

$query->execute();

$user = $query->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password)"])) {

$_SESSION["user_id"] = $user["id"];

$_SESSION["pseudo"] = $user["pseudo"];

return true;
} else {
    return false;
     }
}

function requireRole(array $roleAutorises):void
{
 if (!isset($_SESSION["role"])) {
    header("Location : login.php");
    exit;
    }

    if (!in_array($_SESSION["role"], $roleAutorises)) {
    exit("Accès Interdit");
    }

}