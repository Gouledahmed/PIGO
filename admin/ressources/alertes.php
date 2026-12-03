<?php
require_once __DIR__.'/_common.php';
$rows=$pdo->query('SELECT r.*,c.nom_categorie FROM RESSOURCE r JOIN CATEGORIE_RESSOURCE c ON c.id_categorie=r.id_categorie WHERE r.actif=1 AND r.quantite_stock<=r.seuil_alerte ORDER BY r.quantite_stock ASC')->fetchAll();
module_header('Alertes de stock faible','resources.alerts','Ressources sous leur seuil d’alerte.');
?>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Ressource</th><th>Catégorie</th><th>Stock</th><th>Seuil</th><th>Unité</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['nom'])?></td><td><?=e($r['nom_categorie'])?></td><td><?=r_number($r['quantite_stock'])?></td><td><?=r_number($r['seuil_alerte'])?></td><td><?=e($r['unite'])?></td><td><a class="m-btn primary" href="mouvement_form.php?id=<?=$r['id_ressource']?>">Réapprovisionner</a></td></tr><?php endforeach;?></tbody></table></div><p><?=count($rows)?> alerte(s)</p></div><?php module_footer();?>
