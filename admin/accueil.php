<?php
/**
 * PIGO — Accueil de l'espace administrateur
 * PHP 8.3 / PDO / MySQL-MariaDB
 */
require_once __DIR__ . '/../core/auth.php';
requireRole('ADMINISTRATEUR');

$pageTitle = 'Accueil administrateur';
$activeMenu = 'accueil';

require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();

// Nom de l'administrateur : on utilise les informations déjà disponibles dans le layout/session.
$prenom = '';
if (isset($layoutUser) && is_array($layoutUser)) {
    $prenom = trim((string)($layoutUser['prenom'] ?? ''));
}
if ($prenom === '' && isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    $prenom = trim((string)($_SESSION['user']['prenom'] ?? ''));
}
if ($prenom === '') {
    $prenom = roleLabel((string) (currentUser()['active_role'] ?? 'Administrateur'));
}

// Statistiques réelles. Une table manquante ou une erreur SQL n'empêche pas la page de s'afficher.
$stats = [
    'beneficiaires' => null,
    'benevoles' => null,
    'donateurs' => null,
    'projets' => null,
    'dons' => null,
    'ressources' => null,
];
$queries = [
    'beneficiaires' => 'SELECT COUNT(*) FROM BENEFICIAIRE',
    'benevoles' => 'SELECT COUNT(*) FROM BENEVOLE',
    'donateurs' => 'SELECT COUNT(*) FROM DONATEUR',
    'projets' => 'SELECT COUNT(*) FROM PROJET',
    'dons' => 'SELECT COUNT(*) FROM DON',
    'ressources' => 'SELECT COUNT(*) FROM RESSOURCE',
];
foreach ($queries as $key => $sql) {
    try {
        $stats[$key] = (int)$pdo->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        $stats[$key] = null;
    }
}

$modules = [
    ['title' => 'Gestion des bénéficiaires', 'description' => "Enregistrer les bénéficiaires, consulter leurs profils et suivre leurs demandes d'aide.", 'icon' => '👥', 'url' => 'beneficiaires/index.php', 'img' => 'beneficiaires', 'perm' => ['BENEFICIAIRE_LIRE', 'BENEFICIAIRE_GERER']],
    ['title' => 'Gestion des bénévoles', 'description' => 'Centraliser les profils, compétences, disponibilités et participations des bénévoles.', 'icon' => '🤝', 'url' => 'benevoles/index.php', 'img' => 'benevoles', 'perm' => ['BENEVOLE_LIRE', 'BENEVOLE_GERER']],
    ['title' => 'Gestion des donateurs', 'description' => 'Gérer les personnes et organismes donateurs ainsi que leur historique de dons.', 'icon' => '💝', 'url' => 'donateurs/index.php', 'img' => 'donateurs', 'perm' => ['DONATEUR_LIRE', 'DONATEUR_GERER']],
    ['title' => 'Gestion des dons', 'description' => 'Enregistrer les dons, suivre les paiements et préparer les reçus.', 'icon' => '🎁', 'url' => 'dons/index.php', 'img' => 'dons', 'perm' => ['DON_LIRE', 'DON_GERER']],
    ['title' => 'Gestion des ressources', 'description' => 'Suivre les stocks, les catégories et les mouvements de ressources.', 'icon' => '📦', 'url' => 'ressources/index.php', 'img' => 'ressources', 'perm' => ['RESSOURCE_LIRE', 'RESSOURCE_GERER']],
    ['title' => 'Projets', 'description' => 'Planifier les projets de l’ONG et suivre leur avancement.', 'icon' => '🗂️', 'url' => 'projets/index.php', 'img' => 'projets', 'perm' => ['PROJET_LIRE', 'PROJET_GERER']],
    ['title' => 'Activités', 'description' => 'Organiser les activités, le calendrier et les participants.', 'icon' => '📅', 'url' => 'activites/index.php', 'img' => 'activites', 'perm' => ['ACTIVITE_LIRE', 'ACTIVITE_GERER']],
    ['title' => 'Distributions', 'description' => 'Organiser les distributions et assurer le suivi des bénéficiaires et des ressources.', 'icon' => '🚚', 'url' => 'distributions/index.php', 'img' => 'distributions', 'perm' => ['DISTRIBUTION_LIRE', 'DISTRIBUTION_GERER']],
    ['title' => 'Formations', 'description' => 'Programmer des formations et gérer les inscriptions et présences.', 'icon' => '🎓', 'url' => 'formations/index.php', 'img' => 'formations', 'perm' => ['FORMATION_LIRE', 'FORMATION_GERER']],
    ['title' => 'Utilisateurs et droits', 'description' => 'Administrer les comptes, rôles et autorisations d’accès à la plateforme.', 'icon' => '🔐', 'url' => 'users/index.php', 'img' => 'utilisateurs', 'perm' => ['UTILISATEUR_LIRE', 'UTILISATEUR_MODIFIER', 'UTILISATEUR_CREER', 'ROLE_GERER']],
];
// Seuls les modules autorisés au rôle connecté sont affichés.
$modules = array_values(array_filter($modules, static fn(array $m): bool => hasAnyPermission($m['perm'])));
foreach ($modules as &$m) { $m['status'] = 'Disponible'; $m['class'] = 'available'; }
unset($m);
$canDashboard = hasPermission('DASHBOARD_LIRE');

require_once __DIR__ . '/../includes/layout_start.php';
?>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.admin-module-card { overflow: hidden; }
.module-photo { display: block; margin: -21px -21px 16px; height: 150px; overflow: hidden; }
.module-photo img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s ease; }
.admin-module-card:hover .module-photo img { transform: scale(1.06); }
</style>

<section class="admin-welcome">
    <div class="welcome-copy">
        <span class="eyebrow">ESPACE <?= e(strtoupper(roleLabel((string) (currentUser()['active_role'] ?? 'Administrateur')))) ?></span>
        <h1>Bienvenue, <?= e($prenom) ?> 👋</h1>
        <p>Bienvenue sur <strong>PIGO</strong>, la plateforme numérique de gestion d’une ONG. Retrouvez ici les principaux espaces de travail et les outils de pilotage.</p>
        <?php if ($canDashboard): ?><a class="admin-primary-btn" href="index.php">Accéder au tableau de bord <span aria-hidden="true">→</span></a><?php endif; ?>
    </div>
    <div class="welcome-art" aria-hidden="true">
        <div class="art-circle art-circle-one"></div>
        <div class="art-circle art-circle-two"></div>
        <div class="art-icon">🌍</div>
        <div class="art-caption">Agir · Organiser · Accompagner</div>
    </div>
</section>

<section class="admin-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">EN UN COUP D’ŒIL</span>
            <h2>Vue générale de PIGO</h2>
            <p>Les chiffres affichés proviennent directement de la base de données.</p>
        </div>
        <?php if ($canDashboard): ?><a class="text-link" href="index.php">Voir le tableau de bord →</a><?php endif; ?>
    </div>
    <div class="admin-stat-grid">
        <?php
        $statCards = [
            ['label' => 'Bénéficiaires', 'value' => $stats['beneficiaires'], 'icon' => '👥', 'color' => 'teal'],
            ['label' => 'Bénévoles', 'value' => $stats['benevoles'], 'icon' => '🤝', 'color' => 'blue'],
            ['label' => 'Donateurs', 'value' => $stats['donateurs'], 'icon' => '💝', 'color' => 'pink'],
            ['label' => 'Projets', 'value' => $stats['projets'], 'icon' => '🗂️', 'color' => 'orange'],
        ];
        foreach ($statCards as $card): ?>
            <article class="admin-stat-card">
                <span class="stat-icon <?= e($card['color']) ?>"><?= $card['icon'] ?></span>
                <div class="stat-label"><?= e($card['label']) ?></div>
                <div class="stat-value"><?= $card['value'] === null ? '—' : number_format($card['value'], 0, ',', ' ') ?></div>
                <?php if ($card['value'] === null): ?><small>Statistique momentanément indisponible</small><?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="admin-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">ESPACES DE TRAVAIL</span>
            <h2>Les modules de PIGO</h2>
            <p>Accédez directement aux modules disponibles ou découvrez les fonctionnalités en préparation.</p>
        </div>
    </div>
    <div class="admin-module-grid">
        <?php foreach ($modules as $module): ?>
            <article class="admin-module-card <?= e($module['class']) ?>">
                <?php
                // Photo du module : déposez assets/img/modules/<nom>.jpg (ou .png/.webp) pour remplacer l'illustration .svg.
                $imgSrc = null;
                foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext) {
                    if (is_file(__DIR__ . '/../assets/img/modules/' . $module['img'] . '.' . $ext)) {
                        $imgSrc = BASE_URL . '/assets/img/modules/' . $module['img'] . '.' . $ext;
                        break;
                    }
                }
                ?>
                <?php if ($imgSrc): ?>
                    <a class="module-photo" href="<?= e($module['url']) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e($imgSrc) ?>" alt="" loading="lazy"></a>
                <?php endif; ?>
                <div class="module-card-top">
                    <div class="module-icon"><?= $module['icon'] ?></div>
                    <span class="module-status <?= e($module['class']) ?>"><?= e($module['status']) ?></span>
                </div>
                <h3><?= e($module['title']) ?></h3>
                <p><?= e($module['description']) ?></p>
                <?php if ($module['url']): ?>
                    <a class="module-action" href="<?= e($module['url']) ?>">Découvrir <span aria-hidden="true">→</span></a>
                <?php else: ?>
                    <span class="module-action disabled" aria-disabled="true">Module en préparation</span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="admin-section admin-about-grid">
    <article class="admin-info-card">
        <span class="eyebrow">À PROPOS</span>
        <h2>Pourquoi PIGO ?</h2>
        <p>PIGO vise à centraliser les informations et les opérations de l’ONG dans un espace numérique unique afin de faciliter le suivi, la coordination et la prise de décision.</p>
        <ul>
            <li>Centraliser les données des bénéficiaires, bénévoles et donateurs.</li>
            <li>Organiser les projets, activités, distributions et formations.</li>
            <li>Suivre les dons, paiements et ressources de l’organisation.</li>
            <li>Améliorer la visibilité grâce aux indicateurs et rapports.</li>
        </ul>
    </article>
    <article class="admin-info-card feature-card">
        <span class="eyebrow">FONCTIONNALITÉS PRÉVUES</span>
        <h2>Une plateforme évolutive</h2>
        <div class="feature-list">
            <div><span>✓</span><strong>Gestion centralisée</strong><small>Des informations regroupées et organisées.</small></div>
            <div><span>✓</span><strong>Accès par rôle</strong><small>Des espaces adaptés aux profils utilisateurs.</small></div>
            <div><span>✓</span><strong>Suivi des opérations</strong><small>Un meilleur suivi des activités de l’ONG.</small></div>
            <div><span>✓</span><strong>Tableaux de bord</strong><small>Des indicateurs utiles à la gestion.</small></div>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/../includes/layout_end.php'; ?>
