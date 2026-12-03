<?php
require_once __DIR__ . '/common.php';
$items = [];
$q = $pdo->prepare('SELECT id_don,date_don,type_don,montant,statut FROM DON WHERE id_donateur=? ORDER BY date_don DESC LIMIT 30'); $q->execute([$donId]);
foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $d) {
    $txt = ['ENREGISTRE' => 'a bien été enregistré et attend la validation de l’ONG.', 'VALIDE' => 'a été validé par l’ONG. Merci pour votre générosité !', 'ANNULE' => 'a été annulé par l’ONG.'][$d['statut']] ?? 'est au statut ' . $d['statut'] . '.';
    $items[] = ['date' => $d['date_don'], 'icon' => '💝', 'title' => 'Don #' . $d['id_don'] . ($d['montant'] !== null ? ' · ' . d_money($d['montant']) : ''), 'text' => 'Votre don ' . $txt];
}
$q = $pdo->prepare('SELECT p.id_paiement,p.date_paiement,p.statut,p.id_don FROM PAIEMENT p JOIN DON d ON d.id_don=p.id_don WHERE d.id_donateur=? ORDER BY p.date_paiement DESC LIMIT 30'); $q->execute([$donId]);
foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $p) {
    $txt = ['EN_ATTENTE' => 'est en attente de confirmation.', 'VALIDE' => 'a été confirmé.', 'REFUSE' => 'a été refusé. Contactez l’ONG pour plus d’informations.'][$p['statut']] ?? 'est au statut ' . $p['statut'] . '.';
    $items[] = ['date' => $p['date_paiement'], 'icon' => '💳', 'title' => 'Paiement du don #' . $p['id_don'], 'text' => 'Votre paiement ' . $txt];
}
$q = $pdo->prepare('SELECT r.numero_recu,r.date_emission FROM RECU r JOIN DON d ON d.id_don=r.id_don WHERE d.id_donateur=? ORDER BY r.date_emission DESC LIMIT 30'); $q->execute([$donId]);
foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) { $items[] = ['date' => $r['date_emission'], 'icon' => '🧾', 'title' => 'Reçu ' . $r['numero_recu'], 'text' => 'Votre reçu est disponible dans « Mes reçus ».']; }
usort($items, fn($a, $b) => strcmp((string)$b['date'], (string)$a['date']));
d_header('Notifications', 'notifications', 'Les dernières nouvelles de vos dons, paiements et reçus.');
?>
<div class="v-card"><div class="v-notices">
<?php foreach ($items as $it): ?><article class="v-notice"><span class="v-notice-icon"><?= $it['icon'] ?></span><div><strong><?= e($it['title']) ?></strong><p><?= e($it['text']) ?></p><small><?= e(d_date($it['date'], 'd/m/Y H:i')) ?></small></div></article><?php endforeach; ?>
<?php if (!$items): ?><p class="v-empty">Aucune notification pour le moment.</p><?php endif; ?>
</div></div>
<?php d_footer();
