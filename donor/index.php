<?php
require_once __DIR__ . '/common.php';
$q = $pdo->prepare("SELECT COALESCE(SUM(montant),0) FROM DON WHERE id_donateur=? AND type_don='FINANCIER' AND statut='VALIDE'"); $q->execute([$donId]); $total = (float)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM DON WHERE id_donateur=? AND statut<>'ANNULE'"); $q->execute([$donId]); $nDons = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM DON WHERE id_donateur=? AND statut='ENREGISTRE'"); $q->execute([$donId]); $nWait = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM RECU r JOIN DON d ON d.id_don=r.id_don WHERE d.id_donateur=?"); $q->execute([$donId]); $nRecus = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT id_don,date_don,type_don,montant,description,statut FROM DON WHERE id_donateur=? ORDER BY date_don DESC, id_don DESC LIMIT 5"); $q->execute([$donId]); $last = $q->fetchAll(PDO::FETCH_ASSOC);
$first = explode(' ', trim($cu['name']))[0] ?: 'cher donateur';
d_header('Mon tableau de bord', 'dashboard', 'Bonjour ' . $first . ' 👋 Merci pour votre générosité envers notre ONG.');
?>
<div class="v-stats">
  <article class="v-card v-stat"><span>Total de mes dons</span><strong><?= e(d_money($total)) ?></strong><small>Dons financiers validés</small></article>
  <article class="v-card v-stat"><span>Nombre de dons</span><strong><?= $nDons ?></strong><small>Contributions (hors annulées)</small></article>
  <article class="v-card v-stat"><span>Dons en attente</span><strong><?= $nWait ?></strong><small>À valider par l’ONG</small></article>
  <article class="v-card v-stat"><span>Reçus disponibles</span><strong><?= $nRecus ?></strong><small>Reçus émis par l’ONG</small></article>
</div>
<div class="v-two">
  <section class="v-card">
    <div class="v-card-head"><h2>Mes derniers dons</h2><a href="donations.php">Voir tout</a></div>
    <?php if (!$last): ?><p class="v-empty">Vous n’avez pas encore fait de don. Votre première contribution aidera directement nos bénéficiaires.</p>
    <?php else: ?><div class="v-table-wrap"><table class="v-table"><thead><tr><th>Date</th><th>Type</th><th>Montant</th><th>Statut</th></tr></thead><tbody>
      <?php foreach ($last as $d): ?><tr><td><?= e(d_date($d['date_don'])) ?></td><td><?= e(DONOR_TYPE_LABELS[$d['type_don']] ?? $d['type_don']) ?></td><td><?= $d['montant'] === null ? '—' : e(d_money($d['montant'])) ?></td><td><?= d_badge($d['statut']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
  </section>
  <section class="v-card">
    <div class="v-card-head"><h2>Actions rapides</h2></div>
    <div class="d-actions"><a class="v-btn" href="don.php">💝 Effectuer un don</a><a class="v-btn d-light" href="receipts.php">🧾 Mes reçus</a><a class="v-btn d-light" href="payments.php">💳 Mes paiements</a></div>
    <p class="d-thanks">Chaque don est examiné par l’équipe de l’ONG. Une fois validé, un reçu vous est remis et apparaît dans « Mes reçus ».</p>
  </section>
</div>
<?php d_footer();
