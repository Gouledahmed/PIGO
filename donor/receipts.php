<?php
require_once __DIR__ . '/common.php';
$q = $pdo->prepare('SELECT r.id_recu,r.numero_recu,r.date_emission,r.montant,r.id_don FROM RECU r JOIN DON d ON d.id_don=r.id_don WHERE d.id_donateur=? ORDER BY r.date_emission DESC, r.id_recu DESC');
$q->execute([$donId]); $rows = $q->fetchAll(PDO::FETCH_ASSOC);
d_header('Mes reçus', 'receipts', 'Un reçu est émis par l’ONG pour chaque don financier validé.');
?>
<div class="v-card"><div class="v-table-wrap"><table class="v-table"><thead><tr><th>N° de reçu</th><th>Émis le</th><th>Don</th><th>Montant</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><strong><?= e($r['numero_recu']) ?></strong></td><td><?= e(d_date($r['date_emission'], 'd/m/Y H:i')) ?></td><td>#<?= (int)$r['id_don'] ?></td><td><?= e(d_money2($r['montant'])) ?></td><td><a class="v-btn v-btn-sm" href="recu.php?id=<?= (int)$r['id_recu'] ?>" target="_blank">Voir / imprimer</a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5" class="v-empty">Aucun reçu pour le moment. Il apparaîtra ici dès que l’ONG aura validé votre don financier.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php d_footer();
