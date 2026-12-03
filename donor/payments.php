<?php
require_once __DIR__ . '/common.php';
$q = $pdo->prepare('SELECT p.id_paiement,p.date_paiement,p.montant,p.mode_paiement,p.reference_transaction,p.statut,p.id_don FROM PAIEMENT p JOIN DON d ON d.id_don=p.id_don WHERE d.id_donateur=? ORDER BY p.date_paiement DESC, p.id_paiement DESC');
$q->execute([$donId]); $rows = $q->fetchAll(PDO::FETCH_ASSOC);
d_header('Mes paiements', 'payments', 'Les paiements liés à vos dons financiers, confirmés par l’ONG.');
?>
<div class="v-card"><div class="v-table-wrap"><table class="v-table"><thead><tr><th>Réf.</th><th>Date</th><th>Montant</th><th>Mode</th><th>Transaction</th><th>Statut</th><th>Don</th></tr></thead><tbody>
<?php foreach ($rows as $p): ?><tr><td>#<?= (int)$p['id_paiement'] ?></td><td><?= e(d_date($p['date_paiement'], 'd/m/Y H:i')) ?></td><td><?= e(d_money2($p['montant'])) ?></td><td><?= e(DONOR_MODE_LABELS[$p['mode_paiement']] ?? ($p['mode_paiement'] ?: '—')) ?></td><td><?= e($p['reference_transaction'] ?: '—') ?></td><td><?= d_badge($p['statut'], $p['statut'] === 'VALIDE' ? 'Confirmé' : null) ?></td><td>#<?= (int)$p['id_don'] ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="v-empty">Aucun paiement enregistré. Un paiement est créé automatiquement quand vous faites un don financier.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php d_footer();
