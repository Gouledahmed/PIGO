<?php
require_once __DIR__ . '/_common.php';

$sql = "
    SELECT
        m.id_mouvement,
        m.date_mouvement,
        m.type_mouvement,
        m.quantite,
        m.motif,
        m.commentaire,
        r.nom AS nom_ressource,
        r.unite,
        u.nom AS nom_utilisateur,
        u.prenom
    FROM MOUVEMENT_STOCK AS m
    INNER JOIN RESSOURCE AS r
        ON r.id_ressource = m.id_ressource
    LEFT JOIN UTILISATEUR AS u
        ON u.id_utilisateur = m.id_utilisateur
    ORDER BY m.date_mouvement DESC, m.id_mouvement DESC
";

$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

module_header(
    'Mouvements de stock',
    'resources.movements',
    'Historique des entrées et sorties.'
);
?>

<div class="m-card">
    <div class="m-table-scroll">
        <table class="m-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Ressource</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Motif</th>
                    <th>Commentaire</th>
                    <th>Utilisateur</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="7" class="m-empty">
                            Aucun mouvement de stock enregistré.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $m): ?>
                        <tr>
                            <td><?= e($m['date_mouvement'] ?? '—') ?></td>
                            <td><?= e($m['nom_ressource'] ?? '—') ?></td>
                            <td><?= e($m['type_mouvement'] ?? '—') ?></td>
                            <td>
                                <?= e(r_number($m['quantite'] ?? 0)) ?>
                                <?= e($m['unite'] ?? '') ?>
                            </td>
                            <td><?= e($m['motif'] ?? '—') ?></td>
                            <td><?= e($m['commentaire'] ?? '—') ?></td>
                            <td>
                                <?php
                                $nomUtilisateur = trim(
                                    ($m['prenom'] ?? '') . ' ' . ($m['nom_utilisateur'] ?? '')
                                );
                                ?>
                                <?= e($nomUtilisateur !== '' ? $nomUtilisateur : 'Utilisateur inconnu') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p><?= count($rows) ?> mouvement(s)</p>
</div>

<?php module_footer(); ?>
