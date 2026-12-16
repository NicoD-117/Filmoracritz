<?php 
require_once __DIR__ . "/templates/header.php";
//require_once __DIR__ . "/libs/movie.php";
//require_once __DIR__ . "/libs/pdo.php";

//$movies = getMovies($pdo);

?>

<div class="container col-xxl-8 px-4 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img src="img/FilmoraCritz-logo-sansfond.png" alt="Logo FilmoraCritz" width="600" height="150" loading="lazy">
      </div>

      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">Partager vos avis sur vos films préférés</h1>
        <p class="lead">Découvrez les critiques de la communauté et échangez avec d'autres passionnés de cinéma</p>
        <a href="critiques.php" class="btn btn-primary">Voir les critiques</a>
      </div>
    </div>
</div>

<div class="container px-4 py-5" id="featured-3">
    <h2 class="pb-2 border-bottom">Dernières critiques</h2>
    
    <div class="row">
        <?php //< foreach ($movies as $index => $movie): ?>
        <div class="col-md-4 my-2">
          <div class="card w-100">
            <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top" alt="Exemple">
            <div class="card-body">
              <h5 class="card-title">Titre</h5>
              <a href="movie_critique.php" class="btn btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
        <?php // endforeach; ?>
      </div>
</div>

<div class="container px-4 py-5" id="featured-3">
    <h2 class="pb-2 border-bottom">Sélection de films</h2>
    
    <div class="row">
        
        <div class="col-md-4 my-2">
          <div class="card w-100">
            <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top" alt="Exemple">
            <div class="card-body">
              <h5 class="card-title">Titre</h5>
              <a href="movie_critique.php" class="btn btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
        
      
      </div>
</div>

<?php require_once __DIR__ . "/templates/footer.php"; ?>