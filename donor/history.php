<?php
require_once __DIR__ . '/common.php';
$q = $pdo->prepare("SELECT id_don,date_don,type_don,montant,description,statut FROM DON WHERE id_donateur=? ORDER BY date_don DESC, id_don DESC"); $q->execute([$donId]); $rows = $q->fetchAll(PDO::FETCH_ASSOC);
$years = [];
foreach ($rows as $d) {
    $y = substr((string)$d['date_don'], 0, 4);
    $years[$y] ??= ['total' => 0.0, 'n' => 0];
    if ($d['statut'] !== 'ANNULE') { $years[$y]['n']++; }
    if ($d['statut'] === 'VALIDE' && $d['type_don'] === 'FINANCIER') { $years[$y]['total'] += (float)$d['montant']; }
}
krsort($years);
d_header('Historique', 'donations.history', 'Votre parcours de donateur, année par année.');
?>
<?php if ($years): ?><div class="v-stats"><?php foreach (array_slice($years, 0, 4, true) as $y => $s): ?><article class="v-card v-stat"><span>Année <?= e($y) ?></span><strong><?= e(d_money($s['total'])) ?></strong><small><?= $s['n'] ?> don(s) · financier validé</small></article><?php endforeach; ?></div><?php endif; ?>
<div class="v-card"><div class="v-notices">
<?php foreach ($rows as $d): $fin = $d['type_don'] === 'FINANCIER'; ?>
  <article class="v-notice"><span class="v-notice-icon"><?= $fin ? '💰' : '📦' ?></span><div>
    <strong><?= $fin ? 'Don financier de ' . e(d_money($d['montant'])) : 'Don matériel' ?> <?= d_badge($d['statut']) ?></strong>
    <p><?= nl2br(e(mb_strimwidth((string)($d['description'] ?? ''), 0, 160, '…'))) ?></p>
    <small><?= e(d_date($d['date_don'], 'd/m/Y à H:i')) ?> · Réf. #<?= (int)$d['id_don'] ?></small></div></article>
<?php endforeach; ?>
<?php if (!$rows): ?><p class="v-empty">Votre historique est vide pour le moment.</p><?php endif; ?>
</div></div>
<?php d_footer();
