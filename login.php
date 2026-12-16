if ($isAllowed) {
    header("Location: index.php");
    exit; // arrête la page ici, sinon le reste du code continue de s'exécuter
}