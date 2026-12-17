<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/templates/header.php";

use App\database\Database;
use App\Repository\FilmRepository;

$pdo = Database::getConnection();
$filmRepository = new FilmRepository($pdo);
$movies = $filmRepository->findAll();


?>

<div class="container col-xxl-8 px-4 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img src="img/FilmoraCritz-logo-sansfond.png" alt="Logo FilmoraCritz" width="600" height="150" loading="lazy">
      </div>

      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">Partager vos avis sur vos films préférés</h1>
        <p class="lead">Découvrez les critiques de la communauté et échangez avec d'autres passionnés de cinéma</p>
        <a href="films.php" class="btn btn-primary">Voir les films</a>
      </div>
    </div>
</div>

<div class="container px-4 py-5" id="featured-3">
    <h2 class="pb-2 border-bottom">A l'affiche</h2>
    
    <div class="row">
        <?php foreach ($movies as $index => $movie): ?>
        <div class="col-md-4 my-2">
          <div class="card w-100">
            <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top" alt="Exemple">
            <div class="card-body">
              <h5 class="card-title"><?= $movie["title"] ?></h5>
              <a href="movie_critique.php?id=<?= $movie["id"] ?>" class="btn btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
</div>

<!-- <div class="container px-4 py-5" id="featured-3">
    <h2 class="pb-2 border-bottom">Sélection de films</h2>
    
    <div class="row">
        
        <div class="col-md-4 my-2">
          <div class="card w-100">
            <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top" alt="Exemple">
            <div class="card-body">
              <h5 class="card-title">Titanic</h5>
              <a href="movie_critique.php?id=3" class="btn btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
        
      
      </div>
</div> -->

<?php require_once __DIR__ . "/templates/footer.php"; ?>