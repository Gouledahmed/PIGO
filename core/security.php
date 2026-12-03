<?php
declare(strict_types=1);

/**
 * PIGO — Outils de sécurité : session, protection XSS, CSRF, en-têtes HTTP.
 */
require_once __DIR__ . '/../config/app.php';

/** Échappe une valeur avant affichage en HTML (protection XSS). */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirige vers une page interne (ex. '/auth/login.php') puis arrête le script. */
function redirect(string $chemin): never
{
    header('Location: ' . BASE_URL . $chemin);
    exit;
}

/** Démarre la session avec des paramètres de cookie sécurisés (une seule fois). */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_name(SESSION_NAME);
    ini_set('session.use_strict_mode', '1');   // refuse un identifiant de session inventé par un tiers
    ini_set('session.use_only_cookies', '1');  // jamais d'identifiant dans l'URL

    session_set_cookie_params([
        'lifetime' => 0,                // cookie supprimé à la fermeture du navigateur
        'path'     => BASE_URL . '/',   // limité à PIGO
        'secure'   => $https,           // HTTPS uniquement quand le site est en HTTPS
        'httponly' => true,             // inaccessible au JavaScript (limite le vol par XSS)
        'samesite' => 'Lax',            // limite les envois du cookie depuis d'autres sites
    ]);

    session_start();
}

/** En-têtes de sécurité envoyés sur les pages sensibles. */
function sendSecurityHeaders(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Frame-Options: DENY');                         // pas d'affichage dans une iframe (clickjacking)
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate'); // pas de page privée en cache
}

// ---------------- CSRF ----------------

/** Jeton CSRF lié à la session (créé au besoin). */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Champ caché à placer dans chaque formulaire POST. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/** Compare le jeton reçu avec celui de la session (comparaison à temps constant). */
function verifyCsrf(mixed $token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}
