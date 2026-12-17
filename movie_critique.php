<?php

use App\Database\Database;
use App\Repository\CritiqueRepository;
use App\Repository\FilmRepository;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/src/database/pdo.php';
require_once __DIR__ . '/src/Repository/FilmRepository.php';
require_once __DIR__ . '/src/Repository/CritiqueRepository.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$film = null;
$critiques = [];
$error = '';
$moyenne = 0;
$nombreAvis = 0;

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

            // Nombre de critiques
            $nombreAvis = count($critiques);

            // Calcul de la moyenne
            if ($nombreAvis > 0) {

            $totalNotes = 0;

            foreach ($critiques as $critique) {
            $totalNotes += (int) $critique['note'];
            }

            $moyenne = round($totalNotes / $nombreAvis, 1);
            }
        }

    } catch (RuntimeException $exception) {
        http_response_code(500);
        $error = 'Impossible de charger la fiche pour le moment.';
    }
}

require_once __DIR__ . '/templates/header.php';
?>

<div class="container">
    <?php if ($error !== ''): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
            <div class="col-10 col-sm-8 col-lg-6">
                <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top rounded shadow" alt="Exemple">
            </div>
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>
                    <strong>🎭 Catégorie :</strong><?= htmlspecialchars($film['categories'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
                </p>

            </div>
            
            <div class="film-rating">
                <span class="rating-stars">

            <?php
                $etoilesPleines = (int) round($moyenne);
                    for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $etoilesPleines) {
                        echo "★";
                    } else {
                        echo "☆";
                    }
                    }
            ?>

                </span>

                <span class="rating-score">
                    <?= number_format($moyenne, 1, ',', ' ') ?>/5
                </span>

                <span class="rating-count">
                    (<?= $nombreAvis ?> avis)
                </span>
            </div>
    <?php endif; ?>

<?php // Critiques des utilisateurs ?>

<div class="container mt-5">
    <h2 class="mb-4">Avis des spectateurs</h2>

    <!-- FORMULAIRE DE PUBLICATION -->

    <?php if (isset($_SESSION['user_id'])) : ?>
        <div class="card formulaire-avis p-4 mb-4">
            <h3 class="mb-3">Publier une critique</h3>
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

            <button type="button" id="publier" class="btn btn-primary">Publier l'avis</button>
        </div>

    <?php else : ?>
        <div class="alert alert-info">Connectez-vous pour publier un avis ou voter sur les critiques.</div>
    <?php endif; ?>

    <!-- AFFICHAGE DES CRITIQUES -->

    <div id="listeAvis" class="mt-4">
        <?php if (empty($critiques)) : ?>
            <p>Aucune critique pour ce film.</p>
        <?php else : ?>
            <?php foreach ($critiques as $critique) : ?>
                <article class="avis-film">

                    <!-- PSEUDO -->
                    <div>
                        <strong><?= htmlspecialchars($critique['pseudo'], ENT_QUOTES,'UTF-8') ?></strong>
                    </div>

                   <!-- DATE -->
                    <div>
                        <p><?= htmlspecialchars($critique['created_at'] ?? 'Date inconnue',ENT_QUOTES,'UTF-8') ?>
                        </p>
                    </div>

                    <!-- NOTE -->
                    <div class="note-film">
                        <?php $note = (int) $critique['note'];
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $note ? "★" : "☆";
                                    }
                                    ?>
                        </div>
                        
                    <!-- TITRE -->
                    <h5 class="card-title"><?= htmlspecialchars($critique['titre'], ENT_QUOTES,'UTF-8') ?></h5>

                    <!-- CONTENU -->
                    <p class="mt-3"><?= nl2br(htmlspecialchars($critique['contenu'],ENT_QUOTES,'UTF-8')) ?></p>


                    <!-- LIKE / DISLIKE -->
                    <div class="actions-avis">
                        <?php if (isset($_SESSION['user_id'])) : ?>
                            <button type="button" class="btn btn-outline-success btn-sm utile">
                                👍 Utile (<span>0</span>)
                            </button>

                            <button
                                type="button"
                                class="btn btn-outline-danger btn-sm pasUtile">
                                👎 Pas utile (<span>0</span>)
                            </button>

                        <?php else : ?>

                            <span>
                                👍 Utile (<span>0</span>)
                            </span>

                            <span>
                                👎 Pas utile (<span>0</span>)
                            </span>

                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Chargement du JavaScript -->
<script src="js/critique.js"></script>

    </div>
</div>

<!-- Informations de l'utilisateur connecté -->
<script>
    const estConnecte =
        <?= isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

    const pseudoUtilisateur =
        <?= json_encode(
            $_SESSION['pseudo'] ?? null,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        ); ?>;
</script>

<p><a href="films.php">Retour aux films</a></p>

<?php require_once __DIR__ . '/templates/footer.php'; ?>