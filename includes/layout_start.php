<?php
declare(strict_types=1);

/**
 * PIGO — Début du layout (à inclure APRÈS requireRole() dans une page protégée).
 *
 * Variables que la page peut définir avant l'inclusion :
 *   $pageTitle  : titre affiché dans le header et l'onglet du navigateur
 *   $activeMenu : clé de l'entrée de menu à mettre en évidence (voir config/menu.php)
 *
 * Fermeture : includes/layout_end.php
 */
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/icons.php';

// Sécurité en profondeur : le layout ne s'affiche que pour un utilisateur connecté
// avec un espace actif valide. La vraie protection reste requireRole() dans la page.
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

$layoutUser = currentUser();
$layoutRole = $layoutUser['active_role'];
if ($layoutRole === null) {
    redirectToSpace();
}

// Menu et libellés du rôle actif
$layoutMenus     = require __DIR__ . '/../config/menu.php';
$layoutMenu      = $layoutMenus[$layoutRole] ?? buildStaffMenu($layoutMenus['ADMINISTRATEUR'], $layoutRole); // rôle personnalisé : menu filtré par droits
$layoutRoleLabel = (string) $layoutMenu['role_label'];

// Valeurs par défaut des variables de page
$pageTitle  = isset($pageTitle) ? (string) $pageTitle : roleSpace($layoutRole)['libelle'];
$activeMenu = isset($activeMenu) ? (string) $activeMenu : '';

// Préférence de thème : si la table de préférences n'est pas encore installée, thème clair par défaut.
$layoutTheme = 'clair';
try {
    if (function_exists('getPDO')) {
        $prefStmt = getPDO()->prepare('SELECT theme FROM UTILISATEUR_PREFERENCE WHERE id_utilisateur = ?');
        $prefStmt->execute([(int)($layoutUser['id'] ?? $layoutUser['id_utilisateur'] ?? 0)]);
        $savedTheme = $prefStmt->fetchColumn();
        if (in_array($savedTheme, ['clair', 'sombre', 'systeme'], true)) $layoutTheme = $savedTheme;
    }
} catch (Throwable $e) {
    // La migration est optionnelle pendant l'installation initiale : ne bloque pas les pages.
    error_log('[PIGO] Lecture du thème utilisateur impossible : ' . $e->getMessage());
}

// Initiales pour l'avatar (2 premières lettres des 2 premiers mots du nom)
$layoutInitials = '';
// Séparateur : un ou plusieurs espaces Unicode (espace, tabulation, espace insécable...).
foreach (array_slice(preg_split('/[\p{Z}\s]+/u', trim($layoutUser['name']), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 2) as $mot) {
    $layoutInitials .= mb_strtoupper(mb_substr($mot, 0, 1));
}
if ($layoutInitials === '') {
    $layoutInitials = '?';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/pigo.css">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/layout.css">
</head>
<body class="app" data-role="<?= e(isStaffRole($layoutRole) ? 'ADMINISTRATEUR' : $layoutRole) ?>" data-theme="<?= e($layoutTheme) ?>">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<div class="app-shell">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="app-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <div class="app-main">

        <?php require __DIR__ . '/header.php'; ?>

        <main class="app-content" id="contenu">
