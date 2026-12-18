<?php

use function App\entite\requireRole;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/src/config/config.php';
require_once __DIR__ . '/src/entite/user.php';
require_once __DIR__ . '/src/database/pdo.php';

requireRole(['admin']);
$pdo = \App\database\Database::getConnection();

$query = $pdo->prepare('SELECT id, pseudo, email, role FROM users ORDER BY id');
$query->execute();
$users = $query->fetchAll(PDO::FETCH_ASSOC);

$query = $pdo->prepare(
    "SELECT critiques.id, critiques.titre, critiques.contenu, critiques.note, critiques.film_id, critiques.epingle, users.pseudo
     FROM critiques
     JOIN users ON users.id = critiques.user_id
     ORDER BY critiques.epingle DESC, critiques.created_at DESC"
);
$query->execute();
$critiques = $query->fetchAll(PDO::FETCH_ASSOC);

/* ---------- Petits calculs pour les cartes de statistiques ---------- */
$nbUsers     = count($users);
$nbCritiques = count($critiques);
$nbAdmins    = count(array_filter($users, fn($u) => $u["role"] === "admin"));

require __DIR__ . "/templates/header.php";
?>

<!-- Icônes Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
   /*  /* ================= FOND DE LA PAGE ================= */
    body {
        background: linear-gradient(135deg, #0f2027 0%, #203a43 35%, #2c5364 70%, #3a2c64 100%);
        background-attachment: fixed;
        min-height: 100vh;
    }

    body::before,
    body::after { (
        content: "";
        position: fixed;
        z-index: -1;) 
        border-radius: 50%;
        filter: blur(90px);
        opacity: .45;
    }
    body::before { width: 420px; height: 420px; background: #2f93cd; top: -100px; left: -100px; }
    body::after  { width: 480px; height: 480px; background: #8e44ad; bottom: -150px; right: -120px; }

    header, footer, footer a, header .nav-link { color: #e9eef3 !important; }
    header, footer { border-color: rgba(255, 255, 255, .15) !important; }

    /* ================= BANDEAU DU HAUT ================= */
    .admin-hero {
        background: rgba(255, 255, 255, .10);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 22px;
        color: #fff;
        animation: apparition .6s ease both;
    }

    /* ================= CARTES DE STATISTIQUES (verre teinté bleu nuit) ================= */
    .stat-card {
        background: rgba(20, 40, 60, .55);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 18px;
        color: #f1f5f9;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .35);
        transition: transform .25s, box-shadow .25s, border-color .25s;
        animation: apparition .6s ease both;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        border-color: rgba(47, 147, 205, .6);
        box-shadow: 0 14px 32px rgba(0, 0, 0, .5);
    }
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
    }
    /* Icônes : fond translucide au lieu du fond clair de Bootstrap */
    .stat-icon.bg-primary-subtle { background: rgba(47, 147, 205, .25) !important; color: #6cc3f5 !important; }
    .stat-icon.bg-success-subtle { background: rgba(46, 204, 113, .22) !important; color: #5fe39a !important; }
    .stat-icon.bg-danger-subtle  { background: rgba(231, 76, 60, .25) !important;  color: #ff8a7d !important; }
    .stat-icon.bg-warning-subtle { background: rgba(255, 193, 7, .22) !important;  color: #ffd75e !important; }

    /* ================= CARTES DES TABLEAUX ================= */
    .admin-card {
        background: rgba(20, 40, 60, .55);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 20px;
        color: #f1f5f9;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .4);
        overflow: hidden;
        animation: apparition .7s ease both;
    }
    .admin-card .card-header {
        background: rgba(255, 255, 255, .04);
        border-bottom: 1px solid rgba(255, 255, 255, .10);
        padding: 1.1rem 1.5rem;
        color: #fff;
    }

    /* Tableaux : on change les variables Bootstrap pour passer en sombre */
    .admin-card .table {
        --bs-table-color: #e2e8f0;
        --bs-table-bg: transparent;
        --bs-table-border-color: rgba(255, 255, 255, .08);
        --bs-table-hover-color: #fff;
        --bs-table-hover-bg: rgba(255, 255, 255, .07);
    }
    .admin-card thead th {
        font-size: .75rem;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #94a3b8;
        background: rgba(255, 255, 255, .05);
        border-bottom: 0;
        padding: .85rem 1rem;
    }
    .admin-card tbody td { padding: .9rem 1rem; }

    /* Texte grisé (ID, messages vides...) un peu plus clair pour rester lisible */
    .admin-card .text-muted,
    .stat-card .text-muted { color: #94a3b8 !important; }

    /* Champ de recherche sombre */
    .admin-card .form-control {
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .18);
        color: #fff;
    }
    .admin-card .form-control::placeholder { color: #94a3b8; }
    .admin-card .form-control:focus {
        background: rgba(255, 255, 255, .12);
        border-color: #2f93cd;
        box-shadow: 0 0 0 .2rem rgba(47, 147, 205, .25);
        color: #fff;
    }

    /* Badge "Film n°" : version sombre */
    .admin-card .badge.bg-light {
        background: rgba(255, 255, 255, .10) !important;
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, .2) !important;
    }

    /* Boutons : couleurs un peu plus claires pour bien ressortir sur le fond sombre */
    .admin-card .btn-outline-primary { color: #6cc3f5; border-color: #3b9fd8; }
    .admin-card .btn-outline-primary:hover { background: #2f93cd; color: #fff; }
    .admin-card .btn-outline-danger  { color: #ff8a7d; border-color: #e5604f; }
    .admin-card .btn-outline-danger:hover  { background: #dc3545; color: #fff; }
    .admin-card .btn-outline-warning { color: #ffd75e; border-color: #e0ac00; }
    .admin-card .btn-outline-warning:hover { background: #ffc107; color: #212529; }

    /* Avatar rond avec dégradé */
    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2f93cd, #8e44ad);
        color: #fff;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-transform: uppercase;
    }

    .etoiles { color: #ffc107; letter-spacing: 2px; white-space: nowrap; }

    .contenu-critique {
        max-width: 280px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Critique épinglée : fond doré translucide */
    .ligne-epinglee { --bs-table-bg: rgba(255, 193, 7, .12) !important; }

    /* ================= ANIMATION D'APPARITION ================= */
    @keyframes apparition {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    } */
</style>
<div class="container my-4">

    <!-- ================= BANDEAU DU HAUT ================= -->
    <div class="admin-hero p-4 p-md-5 mb-4 d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill me-2"></i>Espace administrateur</h1>
            <p class="mb-0 opacity-75">Gérez les utilisateurs et modérez les critiques de FilmoraCritz.</p>
        </div>
        <span class="badge bg-light text-primary fs-6 mt-3 mt-md-0">
            <i class="bi bi-person-check-fill me-1"></i>
            <?= htmlspecialchars($_SESSION['user']['pseudo'] ?? 'Admin') ?>
        </span>
    </div>

    <!-- ================= CARTES DE STATISTIQUES ================= -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= $nbUsers ?></div>
                        <small class="text-muted">Utilisateurs</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-chat-square-text-fill"></i></div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= $nbCritiques ?></div>
                        <small class="text-muted">Critiques</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-shield-fill-check"></i></div>
                    <div>
                        <div class="fs-3 fw-bold lh-1"><?= $nbAdmins ?></div>
                        <small class="text-muted">Administrateurs</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= UTILISATEURS ================= -->
    <div class="card admin-card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0"><i class="bi bi-people me-2 text-primary"></i>Utilisateurs</h2>

            <input type="search" class="form-control form-control-sm w-auto"
                   placeholder="Rechercher un utilisateur..."
                   oninput="filtrer(this.value, 'tableUsers')">
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableUsers">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-muted">#<?= $u["id"] ?></td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?= htmlspecialchars(mb_substr($u["pseudo"], 0, 1)) ?></span>
                                <span class="fw-semibold"><?= htmlspecialchars($u["pseudo"]) ?></span>
                            </div>
                        </td>

                        <td><?= htmlspecialchars($u["email"]) ?></td>

                        <td>
                            <?php
                            if ($u["role"] === "admin") {
                                $couleur = "danger";
                                $icone   = "bi-shield-fill";
                            } elseif ($u["role"] === "critique") {
                                $couleur = "warning";
                                $icone   = "bi-pencil-fill";
                            } else {
                                $couleur = "secondary";
                                $icone   = "bi-person-fill";
                            }
                            ?>
                            <span class="badge rounded-pill bg-<?= $couleur ?>">
                                <i class="bi <?= $icone ?> me-1"></i><?= htmlspecialchars($u["role"]) ?>
                            </span>
                        </td>

                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary"
                               href="modifier_utilisateur.php?id=<?= $u["id"] ?>">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>

                            <form method="POST" action="" class="d-inline"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                <input type="hidden" name="id" value="<?= $u["id"] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash3"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= CRITIQUES ================= -->
    <div class="card admin-card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0"><i class="bi bi-chat-square-text me-2 text-success"></i>Critiques</h2>

            <input type="search" class="form-control form-control-sm w-auto"
                   placeholder="Rechercher une critique..."
                   oninput="filtrer(this.value, 'tableCritiques')">
        </div>

        <?php if ($nbCritiques === 0): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Aucune critique pour le moment.
            </div>
        <?php else: ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableCritiques">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Auteur</th>
                        <th>Film</th>
                        <th>Titre</th>
                        <th>Contenu</th>
                        <th>Note</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($critiques as $c): ?>
                    <?php $estEpinglee = !empty($c["epingle"]); ?>
                    <tr class="<?= $estEpinglee ? 'ligne-epinglee' : '' ?>">
                        <td class="text-muted">#<?= $c["id"] ?></td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?= htmlspecialchars(mb_substr($c["pseudo"], 0, 1)) ?></span>
                                <span class="fw-semibold"><?= htmlspecialchars($c["pseudo"]) ?></span>
                            </div>
                        </td>

                        <td><span class="badge bg-light text-dark border">Film n°<?= $c["film_id"] ?></span></td>

                        <td class="fw-semibold">
                            <?php if ($estEpinglee): ?>
                                <i class="bi bi-pin-angle-fill text-warning me-1" title="Critique épinglée"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($c["titre"]) ?>
                        </td>

                        <td class="contenu-critique" title="<?= htmlspecialchars($c["contenu"]) ?>">
                            <?= htmlspecialchars($c["contenu"]) ?>
                        </td>

                        <td>
                            <span class="etoiles">
                                <?= str_repeat("★", (int) $c["note"]) . str_repeat("☆", 5 - (int) $c["note"]) ?>
                            </span>
                        </td>

                        <td class="text-end text-nowrap">
                            <form method="POST" action="epingler_critique.php" class="d-inline">
                                <input type="hidden" name="id" value="<?= $c["id"] ?>">
                                <button type="submit"
                                        class="btn btn-sm <?= $estEpinglee ? 'btn-warning' : 'btn-outline-warning' ?>"
                                        title="<?= $estEpinglee ? 'Désépingler' : 'Épingler en avant' ?>">
                                    <i class="bi bi-pin-angle"></i>
                                </button>
                            </form>

                            <a class="btn btn-sm btn-outline-primary"
                               href="modifier_critiques.php?id=<?= $c["id"] ?>">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>

                            <form method="POST" action="supprimer_critiques.php" class="d-inline"
                                  onsubmit="return confirm('Supprimer cette critique ?');">
                                <input type="hidden" name="id" value="<?= $c["id"] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash3"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>
    </div>

</div>

<script>
// Cache les lignes qui ne contiennent pas le texte tapé dans la recherche
function filtrer(texte, idTableau) {
    texte = texte.toLowerCase();
    document.querySelectorAll('#' + idTableau + ' tbody tr').forEach(function (ligne) {
        ligne.style.display = ligne.textContent.toLowerCase().includes(texte) ? '' : 'none';
    });
}
</script>

<?php require __DIR__ . '/templates/footer.php'; ?>