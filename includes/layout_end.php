<?php
declare(strict_types=1);

/**
 * PIGO — Fin du layout (ferme ce qu'ouvre includes/layout_start.php).
 */
?>
        </main>

        <footer class="app-footer">
            <div class="footer-inner">
                <div class="footer-brand">
                    <span class="footer-logo"><span class="logo-mark"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""></span> <?= e(APP_NAME) ?></span>
                    <p>Plateforme numérique de gestion d'une ONG : bénéficiaires, bénévoles, donateurs, projets, dons et ressources au même endroit.</p>
                </div>
                <nav class="footer-links" aria-label="Liens utiles">
                    <strong>Navigation</strong>
                    <a href="<?= e(BASE_URL) ?>/index.php">Mon espace</a>
                    <a href="<?= e(BASE_URL) ?>/mon_compte/index.php">Mon compte</a>
                    <a href="<?= e(BASE_URL) ?>/parametres/index.php">Paramètres</a>
                </nav>
                <div class="footer-info">
                    <strong>Projet universitaire</strong>
                    <span>Université de Djibouti</span>
                    <span>Faculté des Sciences · L3 Informatique</span>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© <?= e(date('Y')) ?> <?= e(APP_NAME) ?>. Tous droits réservés.</span>
                <span class="footer-status"><i aria-hidden="true"></i> Connecté · <?= e(roleLabel((string) ($layoutRole ?? ''))) ?></span>
            </div>
        </footer>

    </div><!-- /.app-main -->
</div><!-- /.app-shell -->

<script src="<?= e(BASE_URL) ?>/assets/js/pigo.js"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/theme.js"></script>
</body>
</html>
