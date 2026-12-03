<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/auth.php';

startSecureSession();

// Déconnexion uniquement par POST avec jeton CSRF valide :
// un simple lien ou une image piégée ne peut pas déconnecter l'utilisateur.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? null)) {
    logoutUser();
    redirect('/auth/login.php?logout=1');
}

// Tout autre accès : retour à l'accueil (qui redirige selon l'état de connexion).
redirect('/index.php');
