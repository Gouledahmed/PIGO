<?php
declare(strict_types=1);

/**
 * PIGO — Page PROVISOIRE d'un espace (sera remplacée par les vrais tableaux de bord).
 * Attend : $role (nom du rôle de la page appelante). La protection est déjà faite par l'appelant.
 */
$user    = currentUser();
$espace  = ROLE_SPACES[$role];
$multi   = count($user['roles']) > 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($espace['libelle']) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/pigo.css">
</head>
<body class="page-center">
    <main class="panel">
        <div class="logo logo-dark"><span class="logo-mark"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""></span> PIGO</div>
        <h1><?= e($espace['icone']) ?> <?= e($espace['libelle']) ?></h1>
        <div class="alert alert-success">Authentification réussie.</div>

        <table class="info-table">
            <tr><td>Utilisateur</td><td><?= e($user['name']) ?></td></tr>
            <tr><td>Email</td><td><?= e($user['email']) ?></td></tr>
            <tr><td>Espace actif</td><td><?= e($user['active_role']) ?></td></tr>
            <tr><td>Rôles du compte</td><td><?= e(implode(', ', $user['roles'])) ?></td></tr>
        </table>

        <p class="muted">Page provisoire : le tableau de bord sera créé dans une étape ultérieure.</p>

        <div class="panel-footer">
            <?php if ($multi): ?>
                <a class="btn btn-secondary" href="<?= e(BASE_URL) ?>/auth/choose_space.php">Changer d'espace</a>
            <?php endif; ?>
            <?= logoutButton() ?>
        </div>
    </main>
</body>
</html>
