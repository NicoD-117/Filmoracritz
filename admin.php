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
    http_response_code(403);
    exit("Accès refusé.");
}

$query = $pdo->prepare("SELECT id, pseudo, email, role FROM users ORDER BY id");
$query->execute();
$users = $query->fetchAll(PDO::FETCH_ASSOC);

$query = $pdo->prepare (
    "SELECT critiques.id, critiques.film_id, critiques.titre, critiques.contenu, critiques.note, users.pseudo FROM critiques INNER JOIN users ON critiques.user_id = users.id ORDER BY critiques.created_at DESC");

$query->execute();
$critiques = $query->fetchall(PDO::FETCH_ASSOC);

require __DIR__ ."/templates/header.php";
?>

<h1>Espace administrateur</h1>
<table border="1" cellpadding="5">

    <tr>
        <th>ID</th><th>pseudo</th><th>Email</th><th>Role</th>
    </tr>
</table>

<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u["id"] ?></td>
    <td><?= htmlspecialchars($u["pseudo"]) ?></td>
    <td><?= htmlspecialchars($u["email"]) ?></td>
    <td><?= htmlspecialchars($u["role"]) ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Critiques</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Auteur</th><th>Film (id)</th><th>Titre</th>
    <th>Contenu</th><th>Note</th><th>Action</th>
</tr>
<?php foreach ($critiques as $c): ?>
     <tr>
            <td><?= $c["id"] ?></td>
            <td><?= htmlspecialchars($c["pseudo"]) ?></td>
            <td><?= $c["film_id"] ?></td>
            <td><?= htmlspecialchars($c["titre"]) ?></td>
            <td><?= htmlspecialchars($c["contenu"]) ?></td>
            <td><?= $c["note"] ?></td>
            <td>
                <a href="modifier_critique.php?id=<?= $c["id"] ?>">Modifier</a>

    
                <form method="POST" action="supprimer_critique.php" style="display:inline"
                      onsubmit="return confirm('Supprimer cette critique ?');">
                    <input type="hidden" name="id" value="<?= $c["id"] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
</table>