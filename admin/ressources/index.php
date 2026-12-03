<?php
require_once __DIR__.'/_common.php';
$q=trim((string)($_GET['q']??'')); $cat=(int)($_GET['cat']??0);
$sql="SELECT r.*,c.nom_categorie FROM RESSOURCE r JOIN CATEGORIE_RESSOURCE c ON c.id_categorie=r.id_categorie WHERE r.actif=1";
$params=[];
if($q!==''){ $sql.=" AND (r.nom LIKE :q OR r.description LIKE :q2)";$like='%'.$q.'%';$params=['q'=>$like,'q2'=>$like];}
if($cat>0){$sql.=" AND r.id_categorie=:cat";$params['cat']=$cat;}
$sql.=" ORDER BY r.nom";
$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
$cats=$pdo->query('SELECT * FROM CATEGORIE_RESSOURCE ORDER BY nom_categorie')->fetchAll();
module_header('Catalogue des ressources','resources.list','Gestion des ressources et des niveaux de stock.');
?>
<div class="m-card"><form class="m-form" method="get" action="/PIGO/admin/ressources/index.php"><div class="m-grid"><label>Recherche<input name="q" value="<?=e($q)?>" placeholder="Nom ou description"></label><label>Catégorie<select name="cat"><option value="0">Toutes</option><?php foreach($cats as $c):?><option value="<?=$c['id_categorie']?>" <?=$cat===(int)$c['id_categorie']?'selected':''?>><?=e($c['nom_categorie'])?></option><?php endforeach;?></select></label></div><button class="m-btn primary">Filtrer</button> <a class="m-btn secondary" href="/PIGO/admin/ressources/index.php">Réinitialiser</a></form></div>
<div class="m-card"><a class="m-btn primary" href="/PIGO/admin/ressources/form.php">+ Nouvelle ressource</a><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Ressource</th><th>Catégorie</th><th>Stock</th><th>Seuil d'alerte</th><th>Unité</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):$low=(float)$r['quantite_stock']<=(float)$r['seuil_alerte'];?><tr><td><?=e($r['nom'])?></td><td><?=e($r['nom_categorie'])?></td><td><?=r_number($r['quantite_stock'])?></td><td><?=r_number($r['seuil_alerte'])?></td><td><?=e($r['unite'])?></td><td><?=$low?'STOCK FAIBLE':'OK'?></td><td><a class="m-btn secondary" href="/PIGO/admin/ressources/mouvement_form.php?id=<?=$r['id_ressource']?>">Mouvement</a> <a class="m-btn secondary" href="/PIGO/admin/ressources/form.php?id=<?=$r['id_ressource']?>">Modifier</a></td></tr><?php endforeach;?>
</tbody></table></div><p><?=count($rows)?> ressource(s)</p></div>
<?php module_footer();?>
