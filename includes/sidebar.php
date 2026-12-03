<?php
declare(strict_types=1);

/**
 * PIGO — Sidebar : logo, navigation du rôle actif, carte profil, déconnexion.
 * Inclus par layout_start.php (utilise $layoutUser, $layoutMenu, $layoutRoleLabel,
 * $layoutInitials et $activeMenu).
 */

/** Génère un lien de menu (ou une entrée grisée « Bientôt » si la page n'existe pas). */
function sidebarLeaf(array $item, string $activeMenu, bool $isChild = false): string
{
    $classe = 'nav-link' . ($isChild ? ' nav-link-child' : '');
    $icone  = $isChild ? '' : icon((string) ($item['icon'] ?? 'circle'));
    $label  = '<span class="nav-label">' . e((string) $item['label']) . '</span>';

    // Page pas encore développée : entrée visible mais non cliquable.
    if (empty($item['url'])) {
        return '<span class="' . $classe . ' is-disabled" aria-disabled="true">'
             . $icone . $label . '<span class="badge-soon">Bientôt</span></span>';
    }

    $actif = ((string) ($item['key'] ?? '')) === $activeMenu;

    return '<a class="' . $classe . ($actif ? ' is-active' : '') . '"'
         . ' href="' . e(BASE_URL . $item['url']) . '"'
         . ($actif ? ' aria-current="page"' : '') . '>'
         . $icone . $label . '</a>';
}
?>
<aside class="sidebar" id="sidebar" aria-label="Navigation principale">

    <div class="sidebar-head">
        <a class="logo" href="<?= e(BASE_URL) ?>/index.php">
            <span class="logo-mark"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""></span><span>PIGO</span>
        </a>
        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Fermer le menu">
            <?= icon('close') ?>
        </button>
    </div>

    <p class="sidebar-caption"><?= e((string) $layoutMenu['caption']) ?></p>

    <nav class="sidebar-nav">
        <ul class="nav-list">
            <?php foreach ($layoutMenu['items'] as $item): ?>
                <?php if (isset($item['children'])): ?>
                    <?php
                    // Le groupe est ouvert si l'une de ses pages est la page active.
                    $groupeOuvert = false;
                    foreach ($item['children'] as $enfant) {
                        if (!empty($enfant['url']) && ((string) ($enfant['key'] ?? '')) === $activeMenu) {
                            $groupeOuvert = true;
                        }
                    }
                    ?>
                    <li>
                        <details class="nav-group"<?= $groupeOuvert ? ' open' : '' ?>>
                            <summary class="nav-link nav-summary">
                                <?= icon((string) ($item['icon'] ?? 'circle')) ?>
                                <span class="nav-label"><?= e((string) $item['label']) ?></span>
                                <span class="nav-chevron"><?= icon('chevron', 16) ?></span>
                            </summary>
                            <ul class="nav-sub">
                                <?php foreach ($item['children'] as $enfant): ?>
                                    <li><?= sidebarLeaf($enfant, $activeMenu, true) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    </li>
                <?php else: ?>
                    <li><?= sidebarLeaf($item, $activeMenu) ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="sidebar-user">
        <div class="user-card">
            <span class="avatar" aria-hidden="true"><?= e($layoutInitials) ?></span>
            <div class="user-info">
                <strong class="user-name"><?= e($layoutUser['name']) ?></strong>
                <span class="user-role"><?= e($layoutRoleLabel) ?></span>
            </div>
        </div>

        <?php if (count($layoutUser['roles']) > 1): ?>
            <a class="btn btn-outline" href="<?= e(BASE_URL) ?>/auth/choose_space.php">
                <?= icon('swap', 18) ?> Changer d'espace
            </a>
        <?php endif; ?>

        <?= logoutButton() ?>
    </div>

</aside>
