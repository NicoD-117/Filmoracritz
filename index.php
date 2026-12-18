<?php 
require_once __DIR__ . "/templates/header.php";
//require_once __DIR__ . "/libs/movie.php";
//require_once __DIR__ . "/libs/pdo.php";

//$movies = getMovies($pdo);

?>

<style>
  /* ===== Thème identique à admin.php (bleu nuit / violet) ===== */
  :root {
    --nf-red: #2f93cd;        /* ancien rouge, maintenant bleu (on garde le nom pour ne rien casser) */
    --nf-red-dark: #1b5e8c;   /* bleu plus foncé pour le survol */
    --nf-violet: #8e44ad;
    --nf-glass: rgba(20, 40, 60, .55);  /* fond des cartes en verre teinté */
  }

  /* ===== Fond de la page ===== */
  body {
    background: linear-gradient(135deg, #0f2027 0%, #203a43 35%, #2c5364 70%, #3a2c64 100%);
    background-attachment: fixed;   /* le fond reste en place quand on scrolle */
    min-height: 100vh;
    color: #fff;
  }

  /* Deux grosses taches de lumière floues derrière le contenu */
  body::before,
  body::after {
    content: "";
    position: fixed;
    z-index: -1;                    /* derrière tout le reste */
    border-radius: 50%;
    filter: blur(90px);
    opacity: .45;
  }
  body::before { width: 420px; height: 420px; background: #2f93cd; top: -100px; left: -100px; }
  body::after  { width: 480px; height: 480px; background: #8e44ad; bottom: -150px; right: -120px; }

  /* Texte du footer en clair pour rester lisible */
  footer, footer a { color: #e9eef3 !important; }
  footer { border-color: rgba(255,255,255,.15) !important; }

  /* ===== Animations ===== */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(25px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .fade-up { animation: fadeUp .9s ease both; }
  .delay-1 { animation-delay: .15s; }
  .delay-2 { animation-delay: .3s; }
  .delay-3 { animation-delay: .45s; }

  /* ===== Bannière ===== */
  .nf-hero {
    position: relative;
    min-height: 85vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    color: #fff;
    /* fond transparent : on voit le dégradé du body, avec un léger voile pour le texte */
    background: linear-gradient(to right, rgba(15,32,39,.55) 30%, transparent 100%);
  }
  .nf-hero .container { position: relative; z-index: 2; }

  /* Logo : noir -> blanc + halo bleu */
  .nf-logo {
    max-width: 380px;
    width: 100%;
    height: auto;
    filter: brightness(0) invert(1) drop-shadow(0 0 18px rgba(47,147,205,.7));
  }

  .nf-hero h1 {
    font-weight: 800;
    letter-spacing: -1px;
    text-shadow: 2px 2px 14px rgba(0,0,0,.6);
  }
  .nf-hero h1 span {
    /* texte en dégradé bleu -> violet */
    background: linear-gradient(90deg, #4db3f0, #b57edc);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }
  .nf-hero .lead {
    max-width: 540px;
    color: #d6dee6;
    text-shadow: 1px 1px 8px rgba(0,0,0,.6);
  }

  /* Petite étiquette en verre dépoli */
  .nf-tag {
    display: inline-block;
    padding: .3rem .8rem;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 50px;
    font-size: .8rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #e5ecf2;
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(8px);
  }

  /* Bouton principal : dégradé bleu -> violet */
  .btn-nf {
    background: linear-gradient(135deg, #2f93cd, #8e44ad);
    border: 0;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
  }
  .btn-nf:hover {
    color: #fff;
    filter: brightness(1.1);
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(47,147,205,.45);
  }

  /* Bouton secondaire : verre dépoli */
  .btn-nf-light {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.25);
    backdrop-filter: blur(8px);
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    transition: background-color .2s ease, transform .2s ease;
  }
  .btn-nf-light:hover {
    background: rgba(255,255,255,.22);
    color: #fff;
    transform: translateY(-2px);
  }

  /* ===== Titres de rangée ===== */
  .nf-row-title {
    display: flex;
    align-items: center;
    gap: .75rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: .25rem;
  }
  .nf-row-title::before {
    content: "";
    width: 5px;
    height: 1.6rem;
    background: linear-gradient(to bottom, #2f93cd, #8e44ad);  /* barre dégradée */
    border-radius: 3px;
  }

  /* ===== Rangées ===== */
  .nf-row {
    display: flex;
    gap: .8rem;
    overflow-x: auto;
    padding: 2rem .5rem;
    scroll-snap-type: x proximity;
    scrollbar-width: none;
  }
  .nf-row::-webkit-scrollbar { display: none; }

  /* ===== Cartes de films (verre sombre) ===== */
  .nf-card {
    flex: 0 0 auto;
    width: 230px;
    scroll-snap-align: start;
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    background: var(--nf-glass);
    border: 1px solid rgba(255,255,255,.12);
    box-shadow: 0 8px 24px rgba(0,0,0,.4);
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    z-index: 1;
  }
  .nf-card:hover {
    transform: scale(1.1);
    border-color: rgba(47,147,205,.8);
    box-shadow: 0 16px 40px rgba(0,0,0,.7), 0 0 0 2px rgba(47,147,205,.6);
    z-index: 5;
  }
  .nf-card img {
    display: block;
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
  }
  .nf-card .nf-badge {
    position: absolute;
    top: .6rem;
    left: .6rem;
    background: linear-gradient(135deg, #2f93cd, #8e44ad);
    color: #fff;
    font-size: .7rem;
    font-weight: 700;
    padding: .2rem .55rem;
    border-radius: 20px;
    letter-spacing: .5px;
  }
  .nf-card .nf-info {
    position: absolute;
    inset: auto 0 0 0;
    padding: 3rem .9rem .9rem;
    background: linear-gradient(to top, rgba(10,22,34,.97) 20%, transparent);
  }
  .nf-card .nf-title {
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: .2rem;
  }
  .nf-card .nf-stars {
    color: #ffc107;
    font-size: .8rem;
    margin-bottom: .5rem;
  }
  .nf-card .btn { font-size: .8rem; padding: .3rem .8rem; }

  /* ===== Appel à l'action final (verre teinté) ===== */
  .nf-cta {
    border-radius: 20px;
    padding: 3rem 1.5rem;
    text-align: center;
    background: var(--nf-glass);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.12);
    box-shadow: 0 10px 30px rgba(0,0,0,.4);
  }
  .nf-cta .text-secondary { color: #a9b6c3 !important; }

  @media (max-width: 576px) {
    .nf-card { width: 160px; }
    .nf-hero { min-height: 70vh; }
    .nf-logo { max-width: 260px; }
  }
</style>

<!-- ===== BANNIERE ===== -->
<header class="nf-hero">
  <div class="container col-xxl-8 px-4 py-5">
    <img src="img/FilmoraCritz-logo-sansfond.png" alt="Logo FilmoraCritz" class="nf-logo mb-4 fade-up" width="600" height="150">
    <div class="mb-3 fade-up delay-1"><span class="nf-tag">🎬 La communauté des cinéphiles</span></div>
    <h1 class="display-3 mb-3 fade-up delay-1">Partagez vos avis sur <span>vos films préférés</span></h1>
    <p class="lead mb-4 fade-up delay-2">Découvrez les critiques de la communauté et échangez avec d'autres passionnés de cinéma.</p>
    <div class="fade-up delay-3">
      <a href="films.php" class="btn btn-nf btn-lg px-4 me-2">▶ Voir les films</a>
      <a href="#a-l-affiche" class="btn btn-nf-light btn-lg px-4">À l'affiche</a>
    </div>
  </div>
</header>

<main class="container col-xxl-8 px-4 pb-5">

  <!-- ===== A L'AFFICHE ===== -->
  <section id="a-l-affiche" class="mt-5">
    <h2 class="nf-row-title">A l'affiche</h2>
    <div class="nf-row">
      <?php //< foreach ($movies as $index => $movie): ?>
      <div class="nf-card">
        <span class="nf-badge">NOUVEAU</span>
        <img src="https://placehold.co/400x600/222/fff?text=Exemple" alt="Saw">
        <div class="nf-info">
          <div class="nf-title">Saw</div>
          <div class="nf-stars">★★★★☆</div>
          <a href="movie_critique.php?id=2" class="btn btn-nf">Voir la fiche</a>
        </div>
      </div>
      <?php // endforeach; ?>
    </div>
  </section>

  <!-- ===== SELECTION ===== -->
  <section id="selection">
    <h2 class="nf-row-title">Sélection de films</h2>
    <div class="nf-row">
      <div class="nf-card">
        <img src="https://placehold.co/400x600/222/fff?text=Exemple" alt="Titanic">
        <div class="nf-info">
          <div class="nf-title">Titanic</div>
          <div class="nf-stars">★★★★★</div>
          <a href="movie_critique.php?id=3" class="btn btn-nf">Voir la fiche</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== APPEL A L'ACTION ===== -->
  <section class="nf-cta mt-5">
    <h2 class="fw-b²old mb-2">Prêt à partager votre passion ?</h2>
    <p class="text-secondary mb-4">Rejoignez la communauté FilmoraCritz et publiez votre première critique.</p>
    <a href="films.php" class="btn btn-nf btn-lg px-5">Explorer les films</a>
  </section>

</main>

<?php require_once __DIR__ . "/templates/footer.php"; ?>