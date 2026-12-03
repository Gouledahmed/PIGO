<?php
declare(strict_types=1);

/**
 * PIGO — Fin du layout (ferme ce qu'ouvre includes/layout_start.php).
 */
?>
        </main>

        <footer class="app-footer">
            © <?= e(date('Y')) ?> <?= e(APP_NAME) ?> — Plateforme Informatique de Gestion d'une ONG
        </footer>

    </div><!-- /.app-main -->
</div><!-- /.app-shell -->

<script src="<?= e(BASE_URL) ?>/assets/js/pigo.js"></script>
</body>
</html>
