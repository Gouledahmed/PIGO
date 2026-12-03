/**
 * PIGO — JavaScript du layout.
 * Seule fonction : ouvrir / fermer la sidebar en tiroir (tablette et mobile).
 */
(function () {
    'use strict';

    var body     = document.body;
    var sidebar  = document.getElementById('sidebar');
    var toggle   = document.getElementById('sidebarToggle');
    var closeBtn = document.getElementById('sidebarClose');
    var backdrop = document.getElementById('sidebarBackdrop');

    if (!sidebar || !toggle) {
        return;
    }

    // Au-dessus de ce seuil, la sidebar est fixe (le tiroir n'existe plus).
    var desktop = window.matchMedia('(min-width: 1100px)');

    function isOpen() {
        return body.classList.contains('sidebar-open');
    }

    function setOpen(open, restoreFocus) {
        body.classList.toggle('sidebar-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

        if (open && closeBtn) {
            closeBtn.focus();        // le focus entre dans le menu
        } else if (!open && restoreFocus) {
            toggle.focus();          // et revient au bouton à la fermeture
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!isOpen(), true);
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () { setOpen(false, true); });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () { setOpen(false, true); });
    }

    // Touche Échap
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false, true);
        }
    });

    // Clic sur une page du menu : le tiroir se ferme (la page va se recharger)
    sidebar.addEventListener('click', function (event) {
        var link = event.target.closest('a.nav-link');
        if (link && isOpen()) {
            setOpen(false, false);
        }
    });

    // Passage en mode bureau (rotation, redimensionnement) : on referme proprement
    desktop.addEventListener('change', function (event) {
        if (event.matches && isOpen()) {
            setOpen(false, false);
        }
    });
})();
