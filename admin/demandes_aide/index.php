<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO();
$q=trim($_GET['q']??''); $st=trim($_GET['statut']??'');
$sql="SELECT d.*, CONCAT(u.prenom,' ',u.nom) AS beneficiaire, u.email, u.telephone
FROM DEMANDE_AIDE d JOIN BENEFICIAIRE b ON b.id_beneficiaire=d.id_beneficiaire
JOIN UTILISATEUR u ON u.id_utilisateur=b.id_utilisateur";
$where=[];$params=[];
if($q!==''){$where[]="(u.nom LIKE :nom OR u.prenom LIKE :prenom OR u.email LIKE :email OR d.type_aide LIKE :type OR d.description LIKE :desc)";$like="%$q%";foreach(['nom','prenom','email','type','desc'] as $k)$params[":$k"]=$like;}
if($st!==''){$where[]='d.statut=:statut';$params[':statut']=$st;}
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' ORDER BY CASE d.statut WHEN \'EN_ATTENTE\' THEN 0 ELSE 1 END, d.date_demande DESC';
$s=$pdo->prepare($sql);$s->execute($params);$rows=$s->fetchAll(PDO::FETCH_ASSOC);
$counts=[];foreach(['EN_ATTENTE','APPROUVEE','REFUSEE','TRAITEE'] as $x){$c=$pdo->prepare('SELECT COUNT(*) FROM DEMANDE_AIDE WHERE statut=?');$c->execute([$x]);$counts[$x]=(int)$c->fetchColumn();}
module_header("Gestion des demandes d'aide",'help_requests','Centraliser, examiner et suivre les demandes des bénéficiaires.');
?>
<div class="m-stats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:18px">
<?php foreach(['EN_ATTENTE'=>'En attente','APPROUVEE'=>'Approuvées','REFUSEE'=>'Refusées','TRAITEE'=>'Traitées'] as $key=>$label):?><div class="m-card" style="padding:16px"><small><?=e($label)?></small><h2 style="margin:5px 0"><?=$counts[$key]?></h2></div><?php endforeach?>
</div>
<div class="m-toolbar"><form class="m-filter" method="get"><input name="q" value="<?=e($q)?>" placeholder="Nom, email, type ou description"><select name="statut"><option value="">Tous les statuts</option><?php foreach(['EN_ATTENTE','APPROUVEE','REFUSEE','TRAITEE'] as $x):?><option value="<?=e($x)?>" <?=$st===$x?'selected':''?>><?=e($x)?></option><?php endforeach?></select><button class="m-btn m-btn-primary">Filtrer</button><a class="m-btn" href="index.php">Réinitialiser</a></form></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Date</th><th>Bénéficiaire</th><th>Type d'aide</th><th>Statut</th><th>Traitement</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e(date('d/m/Y H:i',strtotime($r['date_demande'])))?></td><td><strong><?=e($r['beneficiaire'])?></strong><br><small><?=e($r['email'])?></small></td><td><?=e($r['type_aide'])?></td><td><?=e($r['statut'])?></td><td><?=!empty($r['date_traitement'])?e(date('d/m/Y',strtotime($r['date_traitement']))):'—'?></td><td><a class="m-btn" href="voir.php?id=<?=(int)$r['id_demande']?>">Voir / traiter</a></td></tr><?php endforeach?>
<?php if(!$rows):?><tr><td colspan="6" class="m-empty">Aucune demande trouvée.</td></tr><?php endif?></tbody></table></div><p><?=count($rows)?> demande(s)</p></div>
<?php module_footer(); ?>
