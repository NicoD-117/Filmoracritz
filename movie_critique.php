<?php

use App\Database\Database;
use App\Repository\CritiqueRepository;
use App\Repository\FilmRepository;

require_once __DIR__ . '/src/database/pdo.php';
require_once __DIR__ . '/src/Repository/FilmRepository.php';
require_once __DIR__ . '/src/Repository/CritiqueRepository.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$film = null;
$critiques = [];
$error = '';

if (!$id) {
    http_response_code(404);
    $error = 'Film introuvable.';
} else {
    try {
        $pdo = Database::getConnection();
        $filmRepository = new FilmRepository($pdo);
        $film = $filmRepository->findById($id);

        if ($film === null) {
            http_response_code(404);
            $error = 'Film introuvable.';
        } else {
            $critiqueRepository = new CritiqueRepository($pdo);
            $critiques = $critiqueRepository->findByFilmId($id);
        }
    } catch (RuntimeException $exception) {
        http_response_code(500);
        $error = 'Impossible de charger la fiche pour le moment.';
    }
}

require_once __DIR__ . '/templates/header.php';

$estConnecte = isset($_SESSION['user']['id']);
$pseudoUtilisateur = $_SESSION['user']['pseudo'] ?? null;
?>

<?php if ($error !== ''): ?>
    <p class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>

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
                <?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?>
            </h1>
        </div>
    </div>
</div>

<script>
const estConnecte = <?= $estConnecte ? 'true' : 'false' ?>;
const pseudoUtilisateur = <?= json_encode($pseudoUtilisateur, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
</script>

<div class="container mt-5">

    <h2 class="mb-4">Avis des spectateurs</h2>
    <p class="small text-muted">Les nouveaux avis et votes de cette démonstration ne sont pas enregistrés.</p>

    <?php if ($estConnecte) : ?>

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

    <div id="listeAvis" class="mt-4">
        <?php foreach ($critiques as $critique): ?>
            <article class="avis-film" data-vote="">
                <div class="d-flex justify-content-between">
                    <strong><?= htmlspecialchars($critique['pseudo'], ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="note-film">
                    <?= str_repeat('★', max(0, min(5, (int) $critique['note']))) ?>
                </div>
                <h3 class="h5 mt-3"><?= htmlspecialchars($critique['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= nl2br(htmlspecialchars($critique['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
                <div class="actions-avis">
                    <button type="button" class="btn btn-outline-success btn-sm utile">👍 Utile (<span>0</span>)</button>
                    <button type="button" class="btn btn-outline-danger btn-sm pasUtile">👎 Pas utile (<span>0</span>)</button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$critiques): ?>
        <p id="aucunAvis">Aucune critique pour ce film.</p>
    <?php endif; ?>

</div>

<script src="js/critique.js"></script>
<?php endif; ?>

<p><a href="films.php">Retour aux films</a></p>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
