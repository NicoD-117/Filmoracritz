<?php
require_once __DIR__ . "/templates/header.php";
//require_once __DIR__ . "/libs/pdo.php";
//require_once __DIR__ . "/libs/movie.php";

// A reactiver après ?
//$id = (int)$_GET['id'];
//$article = getArticleById($pdo, $id);

?>

<?php // description/affichage des films, description et categorie ?>

<div class="container">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        
        <div class="col-10 col-sm-8 col-lg-6">
            <img
            src="https://placehold.co/600x400?text=Exemple"
            class="card-img-top rounded shadow"
            alt="Exemple">
        </div>
        
        <div class="col-lg-6">
            
            <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">
            Film
        </h1>
        
        <div class="film-infos mb-4">
            <p>
                <strong>🎭 Catégorie :</strong>
                Action, Aventure
            </p>
        </div>
        
        <p class="lead">
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Dolores, amet. Cum labore possimus ad vitae minima
            nesciunt commodi eos.
            
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Dolores, amet. Cum labore possimus ad vitae minima
            nesciunt commodi eos.
            
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Dolores, amet. Cum labore possimus ad vitae minima
            nesciunt commodi eos.
            
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Dolores, amet. Cum labore possimus ad vitae minima
            nesciunt commodi eos.
            
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Dolores, amet. Cum labore possimus ad vitae minima
            nesciunt commodi eos.
        </p>
    </div>
</div>



<?php
$pseudoUtilisateur = $_SESSION['pseudo'] ?? null;
?>

<script>
const estConnecte = <?= isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
const pseudoUtilisateur = <?= json_encode($pseudoUtilisateur); ?>;
</script>

<div class="container mt-5">

    <h2 class="mb-4">Avis des spectateurs</h2>

    <?php if (isset($_SESSION['user_id'])) : ?>

        <div class="card formulaire-avis p-4">

            <div class="mb-3">

                <label class="form-label">
                    Note du film
                </label>

                <div id="stars" class="stars">
                    <span class="star" data-note="1">★</span>
                    <span class="star" data-note="2">★</span>
                    <span class="star" data-note="3">★</span>
                    <span class="star" data-note="4">★</span>
                    <span class="star" data-note="5">★</span>
                </div>

            </div>

            <div class="mb-3">

                <label for="avis" class="form-label">
                    Votre avis
                </label>

                <textarea
                    id="avis"
                    class="form-control"
                    rows="4"
                    placeholder="Donnez votre avis sur ce film"></textarea>
            </div>

            <button
                type="button"
                id="publier"
                class="btn btn-primary">
                Publier l'avis
            </button>

        </div>

    <?php else : ?>

        <div class="alert alert-info">
            Connectez-vous pour publier un avis ou voter sur les critiques.
        </div>

    <?php endif; ?>

    <div id="listeAvis" class="mt-4"></div>

</div>

<script src="js/critique.js"></script>
    
<?php require_once __DIR__ . "/templates/footer.php"; ?>