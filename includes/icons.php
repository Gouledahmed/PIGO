<?php
declare(strict_types=1);

/**
 * PIGO — Icônes SVG intégrées (style trait, 24x24, couleur = couleur du texte).
 * Aucune dépendance externe : fonctionne hors ligne sous Wamp.
 *
 * Usage : <?= icon('home') ?>   ou   <?= icon('users', 18) ?>
 * Seuls les noms listés ci-dessous sont acceptés (valeur inconnue => icône « cercle »).
 */

const ICON_PATHS = [
    'home'       => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
    'users'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17.5 14c2.5 0 4 1.7 4 4.5"/>',
    'user'       => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
    'folder'     => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
    'calendar'   => '<rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M3 10h18M8 2.5v4M16 2.5v4"/>',
    'heart'      => '<path d="M12 20.5s-8-4.6-8-10.2A4.6 4.6 0 0 1 12 7.6a4.6 4.6 0 0 1 8 2.7c0 5.6-8 10.2-8 10.2z"/>',
    'graduation' => '<path d="M2 9.5 12 5l10 4.5L12 14z"/><path d="M6 11.5V16c0 1.4 2.7 3 6 3s6-1.6 6-3v-4.5"/><path d="M22 9.5V15"/>',
    'wallet'     => '<path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H19v4"/><path d="M4 7.5V17a2.5 2.5 0 0 0 2.5 2.5H20V9H6.5A2.5 2.5 0 0 1 4 7.5z"/><circle cx="16" cy="14" r="1.2"/>',
    'package'    => '<path d="M12 3 3 7.5v9L12 21l9-4.5v-9z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>',
    'gift'       => '<rect x="3" y="8.5" width="18" height="4" rx="1"/><path d="M5 12.5V20h14v-7.5M12 8.5V20"/><path d="M12 8.5C10 8.5 7.5 8 7.5 6a2 2 0 0 1 3.5-1.3L12 6l1-1.3A2 2 0 0 1 16.5 6c0 2-2.5 2.5-4.5 2.5z"/>',
    'chart'      => '<path d="M4 20V4M4 20h16"/><path d="M8 16v-5M12.5 16V7M17 16v-3"/>',
    'settings'   => '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
    'clipboard'  => '<rect x="5" y="4.5" width="14" height="17" rx="2"/><path d="M9 4.5v-1a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1M9 11h6M9 15h4"/>',
    'card'       => '<rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M2.5 10h19M6.5 15h4"/>',
    'receipt'    => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
    'menu'       => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
    'chevron'    => '<path d="M9 6l6 6-6 6"/>',
    'logout'     => '<path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3"/><path d="M16 8l4 4-4 4M20 12H9"/>',
    'bell'       => '<path d="M6 17h12l-1.5-2v-4.5a4.5 4.5 0 0 0-9 0V15zM10 20a2 2 0 0 0 4 0"/>',
    'swap'       => '<path d="M4 8h14l-3-3M20 16H6l3 3"/>',
    'circle'     => '<circle cx="12" cy="12" r="8"/>',
];

/** Retourne le code SVG de l'icône demandée. */
function icon(string $name, int $size = 20): string
{
    $paths = ICON_PATHS[$name] ?? ICON_PATHS['circle'];

    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24"'
         . ' fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"'
         . ' stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}
