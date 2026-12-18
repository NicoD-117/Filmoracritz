<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/Repository/FilmRepository.php';
require_once __DIR__ . '/src/Repository/CritiqueRepository.php';

use App\database\Database;
use App\Repository\CritiqueRepository;
use App\Repository\FilmRepository;

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

// Publication d'une critique (requête envoyée par js/critique.js)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $repondre = function (int $code, bool $success, string $message = ''): void {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($code);
        echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    };

    if (!isset($_SESSION['user_id'])) {
        $repondre(401, false, 'Vous devez être connecté pour publier une critique.');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        $repondre(400, false, 'Requête invalide.');
    }

    if (!hash_equals($_SESSION['csrf_token'] ?? '', (string) ($data['csrf_token'] ?? ''))) {
        $repondre(403, false, 'Session expirée, rechargez la page.');
    }

    $note    = filter_var($data['note'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    $titre   = trim((string) ($data['titre'] ?? ''));
    $contenu = trim((string) ($data['contenu'] ?? ''));

    if (!$id) {
        $repondre(404, false, 'Film introuvable.');
    }
    if (!$note) {
        $repondre(422, false, 'Veuillez choisir une note entre 1 et 5.');
    }
    if ($titre === '' || mb_strlen($titre) > 100) {   // adaptez 100 à la taille de la colonne titre
        $repondre(422, false, 'Le titre est obligatoire (100 caractères maximum).');
    }
    if ($contenu === '' || mb_strlen($contenu) > 5000) {
        $repondre(422, false, "L'avis est obligatoire (5000 caractères maximum).");
    }

    try {
        $pdo = Database::getConnection();

        if ((new FilmRepository($pdo))->findById($id) === null) {
            $repondre(404, false, 'Film introuvable.');
        }

        (new CritiqueRepository($pdo))->create($id, (int) $_SESSION['user_id'], $titre, $contenu, $note);

        $repondre(201, true, 'Critique publiée.');
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        $repondre(500, false, 'Erreur serveur, veuillez réessayer.');
    }
}

// Affichage de la page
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

            $nombreAvis = count($critiques);

            if ($nombreAvis > 0) {
                $totalNotes = 0;
                foreach ($critiques as $critique) {
                    $totalNotes += (int) $critique['note'];
                }
                $moyenne = round($totalNotes / $nombreAvis, 1);
            }
        }
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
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

        <!-- FICHE DU FILM -->
        <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
            <div class="col-10 col-sm-8 col-lg-6">
                <img src="<?= htmlspecialchars(FilmRepository::afficheUrl($film), ENT_QUOTES, 'UTF-8') ?>"
                    class="img-fluid rounded shadow d-block mx-auto"
                    style="max-height: 500px;"
                    alt="Affiche de <?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>
                    <strong>🎭 Catégorie : </strong><?= htmlspecialchars($film['categories'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
                </p>

                <div class="film-rating">
                    <span class="rating-stars">
                        <?php
                        $etoilesPleines = (int) round($moyenne);
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= $etoilesPleines ? '★' : '☆';
                        }
                        ?>
                    </span>
                    <span class="rating-score"><?= number_format($moyenne, 1, ',', ' ') ?>/5</span>
                    <span class="rating-count">(<?= $nombreAvis ?> avis)</span>
                </div>
            </div>
        </div>

        <!-- AVIS DES SPECTATEURS -->
        <div class="mt-5">
            <h2 class="mb-4">Avis des spectateurs</h2>

            <?php if (isset($_SESSION['user_id'])) : ?>
                <div class="card formulaire-avis p-4 mb-4">
                    <h3 class="mb-3">Publier une critique</h3>

                    <div id="messageForm"></div>

                    <div class="mb-3">
                        <label class="form-label">Note du film</label>
                        <div id="stars" class="stars">
                            <span class="star" data-note="1">★</span>
                            <span class="star" data-note="2">★</span>
                            <span class="star" data-note="3">★</span>
                            <span class="star" data-note="4">★</span>
                            <span class="star" data-note="5">★</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" id="titre" class="form-control" maxlength="100"
                               placeholder="Résumez votre avis en quelques mots">
                    </div>

                    <div class="mb-3">
                        <label for="avis" class="form-label">Votre avis</label>
                        <textarea id="avis" class="form-control" rows="4"
                                  placeholder="Donnez votre avis sur ce film"></textarea>
                    </div>

                    <button type="button" id="publier" class="btn btn-primary">Publier l'avis</button>
                </div>
            <?php else : ?>
                <div class="alert alert-info">Connectez-vous pour publier un avis ou voter sur les critiques.</div>
            <?php endif; ?>

            <div id="listeAvis" class="mt-4">
                <?php if (empty($critiques)) : ?>
                    <p>Aucune critique pour ce film.</p>
                <?php else : ?>
                    <?php foreach ($critiques as $critique) : ?>
                        <article class="avis-film">

                            <div><strong><?= htmlspecialchars($critique['pseudo'], ENT_QUOTES, 'UTF-8') ?></strong></div>

                            <div><p><?= htmlspecialchars($critique['created_at'] ?? 'Date inconnue', ENT_QUOTES, 'UTF-8') ?></p></div>

                            <div class="note-film">
                                <?php
                                $note = (int) $critique['note'];
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $note ? '★' : '☆';
                                }
                                ?>
                            </div>

                            <h5 class="card-title"><?= htmlspecialchars($critique['titre'], ENT_QUOTES, 'UTF-8') ?></h5>

                            <p class="mt-3"><?= nl2br(htmlspecialchars($critique['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>

                            <div class="actions-avis">
                                <?php if (isset($_SESSION['user_id'])) : ?>
                                    <button type="button" class="btn btn-outline-success btn-sm utile">
                                        👍 Utile (<span>0</span>)
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm pasUtile">
                                        👎 Pas utile (<span>0</span>)
                                    </button>
                                <?php else : ?>
                                    <span>👍 Utile (<span>0</span>)</span>
                                    <span>👎 Pas utile (<span>0</span>)</span>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Informations de l'utilisateur connecté -->
        <script>
            const estConnecte = <?= isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            const pseudoUtilisateur = <?= json_encode(
                $_SESSION['pseudo'] ?? null,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ); ?>;

            const csrfToken = <?= json_encode(
                $_SESSION['csrf_token'] ?? '',
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ); ?>;
        </script>

        <script src="js/critique.js"></script>

    <?php endif; ?>

    <p><a href="films.php">Retour aux films</a></p>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>