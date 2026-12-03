<?php
declare(strict_types=1);

/**
 * PIGO — Barre supérieure : bouton du menu (tablette/mobile), titre de la page,
 * rôle actif et utilisateur. Inclus par layout_start.php.
 */
?>
<header class="topbar">
    <button type="button" class="topbar-toggle" id="sidebarToggle"
            aria-controls="sidebar" aria-expanded="false" aria-label="Ouvrir le menu">
        <?= icon('menu', 22) ?>
    </button>

    <h1 class="topbar-title"><?= e($pageTitle) ?></h1>

    <div class="topbar-right">
        <span class="role-badge"><?= e($layoutRoleLabel) ?></span>
        <span class="topbar-name"><?= e($layoutUser['name']) ?></span>
        <span class="avatar" aria-hidden="true"><?= e($layoutInitials) ?></span>
    </div>
</header>
