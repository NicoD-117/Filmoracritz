<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/src/config/config.php';

if (!isset($pdo)) {
    if (isset($conn) && $conn instanceof PDO) {
        $pdo = $conn;
    } else {
        http_response_code(500);
        exit('Impossible de se connecter à la base de données.');
    }
}

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('Accès refusé.');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Si le formulaire est envoyé : on enregistre
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user'; // seulement 2 valeurs possibles

    $query = $pdo->prepare(
        'UPDATE users SET pseudo = :pseudo, email = :email, role = :role WHERE id = :id'
    );
    $query->bindValue(':pseudo', trim($_POST['pseudo']));
    $query->bindValue(':email', trim($_POST['email']));
    $query->bindValue(':role', $role);
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();

    header('Location: admin.php');
    exit;
}

// Sinon : on récupère l'utilisateur pour remplir le formulaire
$query = $pdo->prepare('SELECT id, pseudo, email, role FROM users WHERE id = :id');
$query->bindValue(':id', $id, PDO::PARAM_INT);
$query->execute();
$user = $query->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit('Utilisateur introuvable.');
}

require __DIR__ . '/templates/header.php';
?>

<h1>Modifier l'utilisateur</h1>
<form method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <label>Pseudo :
        <input type="text" name="pseudo" value="<?= htmlspecialchars($user['pseudo']) ?>" required>
    </label><br>

    <label>Email :
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    </label><br>

    <label>Rôle :
        <select name="role">
            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Client</option>
            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
        </select>
    </label><br>

    <button type="submit">Enregistrer</button>
    <a href="admin.php">Annuler</a>
</form>
