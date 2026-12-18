<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../src/config/config.php";

?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet Web Revieweo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="img/FilmoraCritz-logo-small.png">
</head>
<body>
<div class="container">
    <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
        <div class="col-md-3 mb-2 mb-md-0">  
            <a href="index.php" class="d-inline-flex link-body-emphasis text-decoration-none">
             <img src="img/FilmoraCritz-logo-sansfond.png" alt="Logo FilmoraCrit" width="200">
            </a>
        </div>

    <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
        <li><a href="<?= BASE_URL ?>index.php" class="nav-link px-2 link-secondary">Accueil</a></li>
        <li><a href="<?= BASE_URL ?>films.php" class="nav-link px-2">Films</a></li>
        <li><a href="<?= BASE_URL ?>contact.php" class="nav-link px-2">Contact</a></li>
        <?php if (($_SESSION['role'] ?? '') === 'admin') : ?>
          <li><a href="<?= BASE_URL ?>admin.php" class="nav-link px-2">Admin</a></li>
        <?php endif; ?>
      </ul>

      <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search" method="get" action="films.php">
        <input type="search" name="q" class="form-control" placeholder="Rechercher un film ou une catégorie..."
            aria-label="Rechercher" maxlength="100"
            value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </form>

      <div class="col-md-3 text-end">
        <?php if(isset($_SESSION["nickname"])):?>
          <a href="logout.php" class="btn btn-primary">Se déconnecter</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-outline-primary me-2">Se connecter</a>
          <a href="register.php" class="btn btn-primary">S'inscrire</a>
        <?php endif; ?>
      </div>
</header>
</nav>