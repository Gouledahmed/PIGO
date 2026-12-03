<?php
require_once __DIR__ . '/common.php';
$type = (string)($_GET['type'] ?? ''); $statut = (string)($_GET['statut'] ?? '');
$sql = "SELECT d.id_don,d.date_don,d.type_don,d.montant,d.description,d.statut,
 (SELECT COUNT(*) FROM PAIEMENT p WHERE p.id_don=d.id_don) AS nb_pay,
 (SELECT COUNT(*) FROM PAIEMENT p WHERE p.id_don=d.id_don AND p.statut='VALIDE') AS nb_pay_ok,
 (SELECT r.id_recu FROM RECU r WHERE r.id_don=d.id_don LIMIT 1) AS id_recu
 FROM DON d WHERE d.id_donateur=?";
$params = [$donId];
if (isset(DONOR_TYPE_LABELS[$type])) { $sql .= ' AND d.type_don=?'; $params[] = $type; }
if (in_array($statut, ['ENREGISTRE', 'VALIDE', 'ANNULE'], true)) { $sql .= ' AND d.statut=?'; $params[] = $statut; }
$sql .= ' ORDER BY d.date_don DESC, d.id_don DESC';
$q = $pdo->prepare($sql); $q->execute($params); $rows = $q->fetchAll(PDO::FETCH_ASSOC);
d_header('Mes dons', 'donations.mine', 'Suivez l’état de chacune de vos contributions.');
?>
<div class="v-card">
  <form method="get" class="d-filters">
    <select name="type"><option value="">Tous les types</option><?php foreach (DONOR_TYPE_LABELS as $k => $l): ?><option value="<?= e($k) ?>" <?= $type === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
    <select name="statut"><option value="">Tous les statuts</option><?php foreach (['ENREGISTRE', 'VALIDE', 'ANNULE'] as $s): ?><option value="<?= $s ?>" <?= $statut === $s ? 'selected' : '' ?>><?= e(d_status_label($s)) ?></option><?php endforeach; ?></select>
    <button class="v-btn v-btn-sm" type="submit">Filtrer</button><a class="v-btn v-btn-sm d-light" href="donations.php">Réinitialiser</a>
    <a class="v-btn v-btn-sm d-right" href="don.php">＋ Nouveau don</a>
  </form>
  <div class="v-table-wrap"><table class="v-table"><thead><tr><th>Réf.</th><th>Date</th><th>Type</th><th>Montant</th><th>Détails</th><th>Statut</th><th>Paiement</th><th>Reçu</th></tr></thead><tbody>
  <?php foreach ($rows as $d): ?><tr>
    <td>#<?= (int)$d['id_don'] ?></td><td><?= e(d_date($d['date_don'], 'd/m/Y H:i')) ?></td><td><?= e(DONOR_TYPE_LABELS[$d['type_don']] ?? $d['type_don']) ?></td>
    <td><?= $d['montant'] === null ? '—' : e(d_money2($d['montant'])) ?></td><td><small><?= nl2br(e(mb_strimwidth((string)$d['description'], 0, 120, '…'))) ?></small></td>
    <td><?= d_badge($d['statut']) ?></td>
    <td><?php if ($d['type_don'] !== 'FINANCIER'): ?>—<?php elseif ((int)$d['nb_pay_ok'] > 0): echo d_badge('VALIDE', 'Confirmé'); elseif ((int)$d['nb_pay'] > 0): echo d_badge('EN_ATTENTE'); else: ?>—<?php endif; ?></td>
    <td><?= $d['id_recu'] ? '<a class="d-link" href="recu.php?id=' . (int)$d['id_recu'] . '" target="_blank">Voir</a>' : '—' ?></td>
  </tr><?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" class="v-empty">Aucun don à afficher. <a class="d-link" href="don.php">Faire un don</a></td></tr><?php endif; ?>
  </tbody></table></div>
</div>
<?php d_footer();
