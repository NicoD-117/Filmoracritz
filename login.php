<?php 
require_once __DIR__ . "/templates/header.php";
//require_once __DIR__ . "/libs/pdo.php";
//require_once __DIR__ . "/libs/user.php";

/**if (isset($_POST["email"]) && isset($_POST["password"])) {
    $isAllowed = loginUser($pdo, $_POST["email"], $_POST["password"]);

    if($isAllowed){
        header("Location: index.php");
    }
}

*/?>


<div class="container">
    <?php if(isset($isAllowed) && !$isAllowed): ?>
    <div class="alert alert-danger">
        Email ou mot de passe incorrect
    </div>
    <?php endif ?>
    <form method="post" class="">
        <div class="form-floating mb-3"> <input name="email" type="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com"> <label for="floatingInput">Email address</label> </div>
        <div class="form-floating mb-3"> <input name="password" type="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password"> <label for="floatingPassword">Password</label> </div>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit">Se connecter</button>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit" id="loginUser">Se connecter en tant qu'Utilisateur</button>
        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit" id="loginAdmin">Se connecter en tant qu'Admin</button>
    </form>
</div>

<?php require_once __DIR__ . "/templates/footer.php"; ?>