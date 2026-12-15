<?php
 
function loginUser(PDO $pdo, string $email, string $password): bool

{

    $query = $pdo->prepare("SELECT * FROM user WHERE email = :email");

    $query->bindValue(":email", $email);

    $query->execute();
 
    $user = $query->fetch(PDO::FETCH_ASSOC);
 
    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["nickname"] = $user["nickname"];

        return true;

    } else {

        return false;

    }

}
 