<?php
declare(strict_types=1);

/**
 * PIGO — Authentification et contrôle d'accès.
 * Tables utilisées : UTILISATEUR, POSSEDER, ROLE.
 */
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Hash factice : permet de faire le même travail de vérification quand l'email
 * n'existe pas, pour que la durée de réponse ne révèle pas si un compte existe.
 */
const DUMMY_PASSWORD_HASH = '$2y$10$HLgw.sRHA3VqW7bTjjcyH.kJqvH4hMZHByeE418fjgdtLPGMJ6rFq';

// ============================================================
// 1. Accès à la base
// ============================================================

function findUserByEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id_utilisateur, nom, prenom, email, mot_de_passe, statut
         FROM UTILISATEUR
         WHERE email = :email
         LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

function findUserById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id_utilisateur, nom, prenom, email, statut
         FROM UTILISATEUR
         WHERE id_utilisateur = :id
         LIMIT 1'
    );
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

/**
 * Rôles d'un utilisateur (noms de ROLE.nom_role) : rôles de base (ROLE_SPACES)
 * et rôles personnalisés créés depuis Administration › Rôles.
 *
 * @return string[]
 */
function getUserRoles(PDO $pdo, int $idUtilisateur): array
{
    $stmt = $pdo->prepare(
        'SELECT r.nom_role
         FROM POSSEDER p
         JOIN `ROLE` r ON r.id_role = p.id_role
         WHERE p.id_utilisateur = :id
         ORDER BY r.nom_role'
    );
    $stmt->execute(['id' => $idUtilisateur]);

    return array_values($stmt->fetchAll(PDO::FETCH_COLUMN));
}

// ============================================================
// 2. Connexion
// ============================================================

/**
 * Vérifie les identifiants.
 *
 * @return array{success: bool, error?: string, user?: array, roles?: string[]}
 */
function attemptLogin(PDO $pdo, string $email, string $password): array
{
    $user = findUserByEmail($pdo, $email);

    // On vérifie TOUJOURS un hash (réel ou factice) : même durée dans les deux cas.
    $hash  = $user['mot_de_passe'] ?? DUMMY_PASSWORD_HASH;
    $valid = password_verify($password, $hash);

    if ($user === null || !$valid) {
        return ['success' => false, 'error' => 'Email ou mot de passe incorrect.'];
    }

    // Le mot de passe est bon : on peut informer sur l'état du compte.
    if ($user['statut'] !== 'ACTIF') {
        return ['success' => false, 'error' => 'Ce compte n\'est pas actif. Contactez l\'administrateur.'];
    }

    $roles = getUserRoles($pdo, (int) $user['id_utilisateur']);
    if ($roles === []) {
        return ['success' => false, 'error' => 'Aucun espace n\'est associé à ce compte. Contactez l\'administrateur.'];
    }

    // Si l'algorithme de hachage par défaut de PHP a évolué, on met le hash à jour.
    if (password_needs_rehash($user['mot_de_passe'], PASSWORD_DEFAULT)) {
        $upd = $pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe = :h WHERE id_utilisateur = :id');
        $upd->execute([
            'h'  => password_hash($password, PASSWORD_DEFAULT),
            'id' => $user['id_utilisateur'],
        ]);
    }

    return ['success' => true, 'user' => $user, 'roles' => $roles];
}

/** Ouvre la session de l'utilisateur authentifié. */
function startUserSession(array $user, array $roles): void
{
    session_regenerate_id(true); // nouvel identifiant : empêche la fixation de session
    $_SESSION = [];              // on repart d'une session vide (nouveau jeton CSRF aussi)

    $_SESSION['user_id']       = (int) $user['id_utilisateur'];
    $_SESSION['user_name']     = trim($user['prenom'] . ' ' . $user['nom']);
    $_SESSION['user_email']    = $user['email'];
    $_SESSION['roles']         = $roles;
    $_SESSION['active_role']   = count($roles) === 1 ? $roles[0] : null; // null => l'utilisateur doit choisir
    $_SESSION['last_activity'] = time();
}

// ---- Limitation des tentatives (stockée en session) ----

/** Secondes restantes avant de pouvoir réessayer (0 = pas bloqué). */
function loginLockRemaining(): int
{
    return max(0, (int) ($_SESSION['login_locked_until'] ?? 0) - time());
}

function registerFailedLogin(): void
{
    $_SESSION['login_attempts'] = (int) ($_SESSION['login_attempts'] ?? 0) + 1;

    if ($_SESSION['login_attempts'] >= LOGIN_MAX_ATTEMPTS) {
        $_SESSION['login_locked_until'] = time() + LOGIN_LOCK_SECONDS;
        $_SESSION['login_attempts']     = 0;
    }
}

// ============================================================
// 3. État de connexion et redirections
// ============================================================

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/** @return array{id: int, name: string, email: string, roles: string[], active_role: ?string} */
function currentUser(): array
{
    return [
        'id'          => (int) ($_SESSION['user_id'] ?? 0),
        'name'        => (string) ($_SESSION['user_name'] ?? ''),
        'email'       => (string) ($_SESSION['user_email'] ?? ''),
        'roles'       => (array) ($_SESSION['roles'] ?? []),
        'active_role' => $_SESSION['active_role'] ?? null,
    ];
}

/** Envoie l'utilisateur connecté vers son espace (ou vers la page de choix). */
function redirectToSpace(): never
{
    if (!isLoggedIn()) {
        redirect('/auth/login.php');
    }

    $active = $_SESSION['active_role'] ?? null;

    if ($active === null) {
        redirect('/auth/choose_space.php');
    }

    // Administrateur ET rôles personnalisés : page d'accueil de l'Administration
    // (les rôles personnalisés n'y voient que ce que leurs droits autorisent).
    if (isStaffRole($active)) {
        redirect('/admin/accueil.php');
    }

    // Destination habituelle des autres rôles.
    redirect('/' . ROLE_SPACES[$active]['dossier'] . '/index.php');
}

// ============================================================
// 4. Protection des pages (à appeler en haut de chaque page protégée)
// ============================================================

/**
 * Exige un utilisateur connecté ET encore valide en base :
 * le compte doit toujours être ACTIF, et les rôles sont relus à chaque requête
 * (un rôle retiré ou un compte désactivé prend effet immédiatement).
 */
function requireLogin(): void
{
    startSecureSession();
    sendSecurityHeaders();

    if (!isLoggedIn()) {
        redirect('/auth/login.php');
    }

    // Inactivité
    if (time() - (int) ($_SESSION['last_activity'] ?? 0) > SESSION_IDLE_TIMEOUT) {
        logoutUser();
        redirect('/auth/login.php?expired=1');
    }
    $_SESSION['last_activity'] = time();

    // Compte toujours actif ? Rôles à jour ?
    $pdo  = getPDO();
    $user = findUserById($pdo, (int) $_SESSION['user_id']);

    if ($user === null || $user['statut'] !== 'ACTIF') {
        logoutUser();
        redirect('/auth/login.php?disabled=1');
    }

    $roles = getUserRoles($pdo, (int) $_SESSION['user_id']);
    if ($roles === []) {
        logoutUser();
        redirect('/auth/login.php?disabled=1');
    }

    $_SESSION['roles'] = $roles;
    if (!in_array($_SESSION['active_role'] ?? null, $roles, true)) {
        $_SESSION['active_role'] = count($roles) === 1 ? $roles[0] : null;
    }
}

/** Exige que l'utilisateur soit connecté et dans l'espace correspondant à $role. */
function requireRole(string $role): void
{
    requireLogin();

    // Espace Administration : ADMINISTRATEUR + rôles personnalisés (accès limité par leurs droits).
    if ($role === 'ADMINISTRATEUR') {
        $staff = array_filter((array) $_SESSION['roles'], 'isStaffRole');
        if ($staff === []) {
            denyAccess();
        }
        $active = $_SESSION['active_role'] ?? null;
        if ($active === null || !isStaffRole((string) $active)) {
            redirect('/auth/choose_space.php');
        }
        enforceAdminPagePermission();
        return;
    }

    // Il ne possède pas ce rôle en base : accès interdit.
    if (!in_array($role, $_SESSION['roles'], true)) {
        denyAccess();
    }

    // Il possède le rôle mais n'a pas choisi cet espace : on le renvoie choisir.
    if (($_SESSION['active_role'] ?? null) !== $role) {
        redirect('/auth/choose_space.php');
    }
}

// ============================================================
// 4 bis. Droits d'accès (tables DROIT / AUTORISER)
// ============================================================

/** Droits (DROIT.nom_droit) du rôle actif, lus en base une fois par requête. @return string[] */
function userPermissions(): array
{
    static $cache = [];
    $role = (string) ($_SESSION['active_role'] ?? '');
    if ($role === '') {
        return [];
    }
    if (!isset($cache[$role])) {
        $st = getPDO()->prepare(
            'SELECT d.nom_droit FROM AUTORISER a
             JOIN DROIT d ON d.id_droit = a.id_droit
             JOIN `ROLE` r ON r.id_role = a.id_role
             WHERE r.nom_role = ?'
        );
        $st->execute([$role]);
        $cache[$role] = array_map('strval', $st->fetchAll(PDO::FETCH_COLUMN));
    }
    return $cache[$role];
}

/** Le rôle actif possède-t-il ce droit ? L'ADMINISTRATEUR possède tous les droits. */
function hasPermission(string $permission): bool
{
    if (!isLoggedIn()) {
        return false;
    }
    if (($_SESSION['active_role'] ?? null) === 'ADMINISTRATEUR') {
        return true;
    }
    return in_array($permission, userPermissions(), true);
}

/** Au moins un des droits donnés. */
function hasAnyPermission(array $permissions): bool
{
    foreach ($permissions as $p) {
        if (hasPermission((string) $p)) {
            return true;
        }
    }
    return false;
}

function requirePermission(string ...$permissions): void
{
    if (!hasAnyPermission($permissions)) {
        denyAccess();
    }
}

/**
 * Droit(s) nécessaires (l'un d'eux suffit) pour une page de l'Administration.
 * $path est relatif à /admin/ (ex. « beneficiaires/form.php »). null = accessible à tout le personnel.
 * Une page de lecture accepte LIRE ou GERER ; une page d'écriture (ou toute requête POST) exige GERER.
 *
 * @return string[]|null
 */
function adminPermissionForPath(string $path, string $method = 'GET', int $userId = 0): ?array
{
    $parts = explode('/', trim($path, '/'));
    $file  = (string) end($parts);
    if (count($parts) === 1) {
        return $file === 'index.php' ? ['DASHBOARD_LIRE'] : null; // accueil.php : pour tout le personnel
    }
    $module = $parts[0];

    if ($module === 'roles' || ($module === 'users' && $file === 'roles.php')) {
        return ['ROLE_GERER'];
    }
    if ($module === 'users') {
        return match ($file) {
            'index.php'  => ['UTILISATEUR_LIRE', 'UTILISATEUR_MODIFIER', 'UTILISATEUR_CREER'],
            'form.php'   => [$userId > 0 ? 'UTILISATEUR_MODIFIER' : 'UTILISATEUR_CREER'],
            'toggle.php' => ['UTILISATEUR_DESACTIVER'],
            default      => ['UTILISATEUR_MODIFIER'],
        };
    }

    // module => [droit de lecture, droit d'écriture]
    $map = [
        'beneficiaires' => ['BENEFICIAIRE_LIRE', 'BENEFICIAIRE_GERER'],
        'benevoles'     => ['BENEVOLE_LIRE', 'BENEVOLE_GERER'],
        'donateurs'     => ['DONATEUR_LIRE', 'DONATEUR_GERER'],
        'projets'       => ['PROJET_LIRE', 'PROJET_GERER'],
        'activites'     => ['ACTIVITE_LIRE', 'ACTIVITE_GERER'],
        'formations'    => ['FORMATION_LIRE', 'FORMATION_GERER'],
        'ressources'    => ['RESSOURCE_LIRE', 'RESSOURCE_GERER'],
        'distributions' => ['DISTRIBUTION_LIRE', 'DISTRIBUTION_GERER'],
        'dons'          => ['DON_LIRE', 'DON_GERER'],
        'paiements'     => ['PAIEMENT_GERER', 'PAIEMENT_GERER'],
        'recus'         => ['RECU_LIRE', 'PAIEMENT_GERER'],
        'rapports'      => ['RAPPORT_LIRE', 'RAPPORT_LIRE'],
        'demandes_aide' => ['DEMANDE_AIDE_LIRE', 'DEMANDE_AIDE_TRAITER'],
    ];
    if (!isset($map[$module])) {
        return ['PARAMETRES_GERER']; // module inconnu : réservé
    }
    [$lire, $ecrire] = $map[$module];

    $lectureSeule = in_array($file, ['index.php', 'voir.php', 'calendrier.php', 'alertes.php', 'mouvements.php', 'inventaire.php', 'categories.php', 'participants.php'], true);
    if ($lectureSeule && $method === 'GET') {
        return array_values(array_unique([$lire, $ecrire]));
    }
    return [$ecrire];
}

/** Vérifie le droit requis par la page admin courante (rôles personnalisés uniquement). */
function enforceAdminPagePermission(): void
{
    if (($_SESSION['active_role'] ?? null) === 'ADMINISTRATEUR') {
        return;
    }
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $pos    = strpos($script, '/admin/');
    if ($pos === false) {
        return;
    }
    $need = adminPermissionForPath(substr($script, $pos + 7), (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'), (int) ($_GET['id'] ?? 0));
    if ($need !== null && !hasAnyPermission($need)) {
        denyAccess();
    }
}

/**
 * Menu Administration filtré pour un rôle personnalisé : seules les pages autorisées restent.
 * @return array menu au format de config/menu.php
 */
function buildStaffMenu(array $adminMenu, string $role): array
{
    $allowed = static function (array $item): bool {
        $url = (string) ($item['url'] ?? '');
        if ($url === '') {
            return false;
        }
        if (!str_starts_with($url, '/admin/')) {
            return true; // Mon compte, Paramètres
        }
        $need = adminPermissionForPath(substr($url, 7));
        return $need === null || hasAnyPermission($need);
    };

    $items = [];
    foreach ($adminMenu['items'] as $item) {
        if (isset($item['children'])) {
            $children = array_values(array_filter($item['children'], $allowed));
            if ($children !== []) {
                $item['children'] = $children;
                $items[] = $item;
            }
        } elseif ($allowed($item)) {
            $items[] = $item;
        }
    }
    return ['role_label' => roleLabel($role), 'caption' => 'Accès selon vos droits', 'items' => $items];
}

/** Page 403 « accès refusé ». */
function denyAccess(): never
{
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Accès refusé — <?= e(APP_NAME) ?></title>
        <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/pigo.css">
    </head>
    <body class="page-center">
        <main class="panel">
            <h1>Accès refusé</h1>
            <p class="muted">Vous n'avez pas les droits nécessaires pour consulter cette page.</p>
            <a class="btn btn-primary" href="<?= e(BASE_URL) ?>/index.php">Retour à mon espace</a>
        </main>
    </body>
    </html>
    <?php
    exit;
}

// ============================================================
// 5. Déconnexion
// ============================================================

/** Détruit complètement la session (données + cookie). */
function logoutUser(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        startSecureSession();
    }

    $_SESSION = [];

    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite'] ?? 'Lax',
    ]);

    session_destroy();
}

/** Bouton de déconnexion : un formulaire POST protégé par jeton CSRF. */
function logoutButton(): string
{
    return '<form method="post" action="' . e(BASE_URL) . '/auth/logout.php" class="inline-form">'
         . csrfField()
         . '<button type="submit" class="btn btn-outline">Se déconnecter</button>'
         . '</form>';
}
