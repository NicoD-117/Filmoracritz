<?php
 
function verifyUserLoginPassword(PDO $pdo, string $email, string $password)
{
    $query = $pdo->prepare(
        'SELECT id, pseudo, password, role FROM users WHERE email = :email'
    );
    $query->bindValue(':email', $email);
    $query->execute();
 
    $user = $query->fetch(PDO::FETCH_ASSOC);
 
    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']);
        return $user;
    }
 
    return false;
}
 
$errors = [];
 
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
 
    if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($password) || $password === '') {
        $errors[] = 'Email ou mot de passe incorrect';
    } else {
        try {
        require_once __DIR__ . '/src/database/Database.php';
        $pdo = \App\database\Database::getConnection();
        $user = verifyUserLoginPassword($pdo, $email, $password);
 
            if ($user) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
            
            session_regenerate_id(true);

            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['pseudo'] = $user['pseudo'];
            $_SESSION['nickname'] = $user['pseudo'];
            $_SESSION['role'] = $user['role'];
        
    if ($user['role'] === 'admin') {
    header('Location: admin.php');
} else {
    header('Location: index.php');
}
exit;
            exit;

            } else {
                $errors[] = 'Email ou mot de passe incorrect';
            }
        } catch (RuntimeException $e) {
            $errors[] = 'Connexion indisponible pour le moment';
        }
    }
}
 
require_once __DIR__ . '/templates/header.php';
?>
 
<div class="container">
    <?php foreach ($errors as $error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php endforeach; ?>
    <form method="post" class="">
        <div class="form-floating mb-3"> <input name="email" type="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com"> <label for="floatingInput">Email address</label> </div>
        <div class="form-floating mb-3"> <input name="password" type="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password"> <label for="floatingPassword">Password</label> </div>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="button" id="loginUser">Utilisateur</button>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="button" id="loginAdmin">Admin</button>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit">Se connecter</button>
    </form>
</div>
 
<script src="js/login.js"></script>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
 