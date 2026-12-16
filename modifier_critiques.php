<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/src/config/config.php";
require_once __DIR__ . "/src/database/pdo.php";  
require_once __DIR__ . "/src/entite/user.php";


$pdo = \App\database\Database::getConnection();


$roleAutorise = ["user", "critique", "admin"];
if (!isset($_SESSION["role"]) || !in_array($_SESSION["role"], $roleAutorise, true)) {
    http_response_code(403);
    exit("Accès refusé");
}


$critiqueId = (int) ($_GET["id"] ?? 0);

$query = $pdo->prepare("SELECT * FROM critiques WHERE id = :id");
$query->bindValue(":id", $critiqueId);
$query->execute();
$critique = $query->fetch(PDO::FETCH_ASSOC);

if (!$critique) {
    exit("Critique introuvable");
}


$isAdmin  = $_SESSION["role"] === "admin";
$isAuthor = $_SESSION["user_id"] == $critique["user_id"];

if (!$isAdmin && !$isAuthor) {
    http_response_code(403);  
    exit("Tu n'as pas le droit de modifier cette critique");
}

$erreur = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre   = trim($_POST["titre"] ?? "");   
    $contenu = trim($_POST["contenu"] ?? "");
    $note    = (int) ($_POST["note"] ?? 0);

    
    if ($titre === "" || $contenu === "" || $note < 1 || $note > 5) {
        $erreur = "Remplis tous les champs et mets une note entre 1 et 5";
    } else {
       
        $update = $pdo->prepare(
            "UPDATE critiques
             SET titre = :titre, contenu = :contenu, note = :note, updated_at = NOW()
             WHERE id = :id"
        );
        $update->bindValue(":titre", $titre);
        $update->bindValue(":contenu", $contenu);
        $update->bindValue(":note", $note);
        $update->bindValue(":id", $critiqueId);
        $update->execute();

        header("Location: " . ($isAdmin ? "admin.php" : "index.php"));
        exit; 
    }
}

require __DIR__ . "/templates/header.php";
?>

<div class="container">
    <h1>Modifier la critique</h1>

    <?php if ($erreur !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control"
                   value="<?= htmlspecialchars($critique["titre"]) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" rows="5" required><?= htmlspecialchars($critique["contenu"]) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Note (1 à 5)</label>
            <input type="number" name="note" class="form-control" min="1" max="5"
                   value="<?= (int) $critique["note"] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?php require __DIR__ . "/templates/footer.php"; ?>