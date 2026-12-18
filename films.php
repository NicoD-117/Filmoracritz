<?php

use App\Database\Database;
use App\Repository\FilmRepository;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/Repository/FilmRepository.php';

$terme = trim((string) ($_GET['q'] ?? ''));
$terme = mb_substr($terme, 0, 100);

$films = [];
$error = '';

try {
    $repository = new FilmRepository(Database::getConnection());

    if ($terme !== '') {
        $films = $repository->search($terme);
    } else {
        $films = $repository->findAll();
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $error = 'Impossible de charger les films pour le moment.';
}

require_once __DIR__ . '/templates/header.php';
?>
<h1>Films</h1>

<?php if ($terme !== '' && $error === ''): ?>
    <p class="text-muted">
        <?= count($films) ?> résultat<?= count($films) > 1 ? 's' : '' ?>
        pour « <?= htmlspecialchars($terme, ENT_QUOTES, 'UTF-8') ?> »
        — <a href="films.php">Voir tous les films</a>
    </p>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <p class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif (!$films): ?>
    <p>
        <?= $terme !== ''
            ? 'Aucun film trouvé pour « ' . htmlspecialchars($terme, ENT_QUOTES, 'UTF-8') . ' ».'
            : 'Aucun film pour le moment.' ?>
    </p>
<?php else: ?>
    <div class="row">
        <?php foreach ($films as $film): ?>
            <div class="col-md-4 my-2">
                <div class="card w-100">
                    <img src="<?= htmlspecialchars(FilmRepository::afficheUrl($film), ENT_QUOTES, 'UTF-8') ?>"
                         class="card-img-top"
                         style="height: 400px; object-fit: cover;"
                         alt="Affiche de <?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($film['title'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <a href="movie_critique.php?id=<?= (int) $film['id'] ?>" class="btn btn-primary">Voir la fiche</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/templates/footer.php'; ?>