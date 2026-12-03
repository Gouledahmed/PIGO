<?php
require_once __DIR__.'/_common.php';
$rows=$pdo->query('SELECT r.*,c.nom_categorie FROM RESSOURCE r JOIN CATEGORIE_RESSOURCE c ON c.id_categorie=r.id_categorie WHERE r.actif=1 ORDER BY c.nom_categorie,r.nom')->fetchAll();
$total=count($rows);$low=0;foreach($rows as $r){if((float)$r['quantite_stock']<=(float)$r['seuil_alerte'])$low++;}
module_header('Inventaire','resources.inventory','Vue globale du stock.');
?>
<div class="m-card"><div class="m-grid"><div><h3><?=$total?></h3><p>Ressources actives</p></div><div><h3><?=$low?></h3><p>Stocks sous seuil</p></div></div><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Catégorie</th><th>Ressource</th><th>Stock</th><th>Seuil</th><th>Unité</th><th>Statut</th></tr></thead><tbody><?php foreach($rows as $r):$isLow=(float)$r['quantite_stock']<=(float)$r['seuil_alerte'];?><tr><td><?=e($r['nom_categorie'])?></td><td><?=e($r['nom'])?></td><td><?=r_number($r['quantite_stock'])?></td><td><?=r_number($r['seuil_alerte'])?></td><td><?=e($r['unite'])?></td><td><?=$isLow?'STOCK FAIBLE':'OK'?></td></tr><?php endforeach;?></tbody></table></div></div><?php module_footer();?>
