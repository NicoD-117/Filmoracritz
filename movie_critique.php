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
            </div>
        </div>

        <h2>Critiques</h2>
        <?php if (!$critiques): ?>
            <p>Aucune critique pour ce film.</p>
        <?php else: ?>
            <?php foreach ($critiques as $critique): ?>
                <article class="card mb-3">
                    <div class="card-body">
                        <h3 class="card-title"><?= htmlspecialchars($critique['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="card-text">Par <?= htmlspecialchars($critique['pseudo'], ENT_QUOTES, 'UTF-8') ?> · Note : <?= (int) $critique['note'] ?></p>
                        <p class="card-text"><?= nl2br(htmlspecialchars($critique['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
    <p><a href="critiques.php">Retour aux films</a></p>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>








