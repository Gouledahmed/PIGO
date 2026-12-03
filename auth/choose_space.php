<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/auth.php';

requireLogin();

$roles = $_SESSION['roles'];

// Un seul rôle : pas de choix à faire.
if (count($roles) === 1 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['active_role'] = $roles[0];
    redirectToSpace();
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $choix = (string) ($_POST['role'] ?? '');

    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Veuillez réessayer.';
    } elseif (!in_array($choix, $roles, true)) {
        // Le rôle demandé doit faire partie de ceux lus en base : on ne fait pas confiance au formulaire.
        $error = 'Espace invalide.';
    } else {
        $_SESSION['active_role'] = $choix;
        redirectToSpace();
    }
}

$user = currentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choisir mon espace — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/pigo.css">
</head>
<body class="page-center">
    <main class="panel panel-wide">
        <div class="logo logo-dark"><span class="logo-mark"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""></span> PIGO</div>
        <h1>Bonjour <?= e($user['name']) ?></h1>
        <p class="muted">Votre compte donne accès à plusieurs espaces. Lequel souhaitez-vous ouvrir ?</p>

        <?php if ($error): ?>
            <div class="alert alert-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="space-grid">
            <?php foreach ($roles as $role): ?>
                <?php $espace = roleSpace($role); ?>
                <form method="post" action="">
                    <?= csrfField() ?>
                    <input type="hidden" name="role" value="<?= e($role) ?>">
                    <button type="submit" class="space-card">
                        <span class="space-icon"><?= e($espace['icone']) ?></span>
                        <strong><?= e($espace['libelle']) ?></strong>
                        <small><?= e($espace['description']) ?></small>
                    </button>
                </form>
            <?php endforeach; ?>
        </div>

        <div class="panel-footer"><?= logoutButton() ?></div>
    </main>
</body>
</html>
