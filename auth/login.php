<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/auth.php';

startSecureSession();
sendSecurityHeaders();

// Déjà connecté : on l'envoie directement dans son espace.
if (isLoggedIn()) {
    redirectToSpace();
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Veuillez réessayer.';
    } elseif (($wait = loginLockRemaining()) > 0) {
        $error = "Trop de tentatives. Réessayez dans {$wait} seconde(s).";
    } elseif ($email === '' || $password === '') {
        $error = 'Veuillez renseigner votre email et votre mot de passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180 || strlen($password) > 1000) {
        $error = 'Email ou mot de passe incorrect.';
    } else {
        $result = attemptLogin(getPDO(), $email, $password);

        if ($result['success']) {
            startUserSession($result['user'], $result['roles']);
            redirectToSpace();
        }

        registerFailedLogin();
        $error = $result['error'];
    }
}

// Messages d'information (arrivée depuis une redirection)
$info = null;
if (isset($_GET['logout'])) {
    $info = 'Vous avez été déconnecté.';
} elseif (isset($_GET['expired'])) {
    $info = 'Votre session a expiré par inactivité. Veuillez vous reconnecter.';
} elseif (isset($_GET['disabled'])) {
    $info = 'Votre accès n\'est plus valide. Contactez l\'administrateur.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/pigo.css">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/auth.css">
    <link rel="icon" type="image/svg+xml" href="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg">
</head>
<body class="auth-page">
<div class="auth-layout">

    <aside class="auth-brand">
        <div class="brand-top">
            <img class="brand-logo" src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt="Logo PIGO">
            <div class="brand-name">PIGO<small>PLATEFORME NUMÉRIQUE</small></div>
        </div>

        <div class="brand-body">
            <h2>Plateforme Numérique de <span>Gestion d'une ONG</span></h2>
            <p>Bénévoles, bénéficiaires, donateurs, projets, dons et ressources : pilotez toute l'action de votre ONG depuis un seul espace sécurisé.</p>
            <ul class="brand-features">
                <li><span class="ico">👥</span><div><strong>Gestion centralisée</strong><small>Bénéficiaires, bénévoles et donateurs réunis</small></div></li>
                <li><span class="ico">🎁</span><div><strong>Dons et distributions</strong><small>Suivi des dons, des stocks et des aides remises</small></div></li>
                <li><span class="ico">🔐</span><div><strong>Accès par rôle</strong><small>Chaque utilisateur voit ce que ses droits autorisent</small></div></li>
            </ul>
        </div>

        <div class="brand-foot">© <?= e(date('Y')) ?> PIGO · Université de Djibouti — Faculté des Sciences</div>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <div class="card-logo"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""> PIGO</div>
            <h1>Bon retour 👋</h1>
            <p class="muted">Connectez-vous pour accéder à votre espace PIGO.</p>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert">⚠️ <span><?= e($error) ?></span></div>
            <?php elseif ($info): ?>
                <div class="alert alert-info">ℹ️ <span><?= e($info) ?></span></div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <?= csrfField() ?>

                <div class="field">
                    <label for="email">Adresse email</label>
                    <div class="input-wrap">
                        <span class="ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg></span>
                        <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nom@exemple.com"
                               maxlength="180" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Mot de passe</label>
                    <div class="input-wrap">
                        <span class="ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="3"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span>
                        <input type="password" id="password" name="password" placeholder="Votre mot de passe"
                               autocomplete="current-password" required>
                        <button type="button" class="toggle-pass" id="togglePass" aria-label="Afficher ou masquer le mot de passe">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Se connecter
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <p class="auth-help">Mot de passe oublié ? Contactez l'administrateur de votre ONG.</p>
            <div class="auth-secure">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                Connexion sécurisée · session protégée
            </div>
        </div>
    </main>

</div>
<script>
document.getElementById('togglePass').addEventListener('click', function () {
    var i = document.getElementById('password');
    i.type = i.type === 'password' ? 'text' : 'password';
});
</script>
</body>
</html>
