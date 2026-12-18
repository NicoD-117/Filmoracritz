<?php


require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . '/src/Repository/FilmRepository.php';

use App\database\Database;
use App\Repository\FilmRepository;

$films = [];
$error = '';

try {
    $pdo = Database::getConnection();
    $repository = new FilmRepository($pdo);
    $films = $repository->findAll();
} catch (RuntimeException $exception) {
    $error = 'Impossible de charger les films pour le moment.';
}

require_once __DIR__ . '/templates/header.php';
?>
<h1>Films</h1>

<?php if ($error !== ''): ?>
    <p class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif (!$films): ?>
    <p>Aucun film pour le moment.</p>
<?php else: ?>
    <div class="row">
        <?php foreach ($films as $film): ?>
            <div class="col-md-4 my-2">
                <div class="card w-100">
                    <img src="https://placehold.co/600x400?text=Exemple" class="card-img-top" alt="Exemple">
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
