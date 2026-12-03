<?php
declare(strict_types=1);

require_once __DIR__ . '/core/auth.php';

startSecureSession();

// Point d'entrée : connecté => son espace, sinon => page de connexion.
if (isLoggedIn()) {
    redirectToSpace();
}

redirect('/auth/login.php');
