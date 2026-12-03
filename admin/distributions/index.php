<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO(); $q=trim($_GET['q']??''); $st=trim($_GET['statut']??'');
$sql="SELECT d.*, CONCAT(u.prenom,' ',u.nom) AS organisateur,
(SELECT COUNT(*) FROM DETAIL_DISTRIBUTION dd WHERE dd.id_distribution=d.id_distribution) AS nb_ressources,
(SELECT COUNT(*) FROM BENEFICIAIRE_DISTRIBUTION bd WHERE bd.id_distribution=d.id_distribution) AS nb_benef
FROM DISTRIBUTION d LEFT JOIN UTILISATEUR u ON u.id_utilisateur=d.id_utilisateur";
$where=[]; $params=[];
if ($q !== '') {
    $where[]="(d.lieu LIKE :lieu OR d.description LIKE :description)";
    $like="%".$q."%";
    $params[':lieu']=$like;
    $params[':description']=$like;
}
if ($st !== '') {
    $where[]="d.statut = :statut";
    $params[':statut']=$st;
}
if ($where) $sql .= " WHERE ".implode(" AND ",$where);
$sql .= " ORDER BY d.date_distribution DESC,d.id_distribution DESC";
$s=$pdo->prepare($sql);
$s->execute($params);
$rows=$s->fetchAll();
module_header('Gestion des distributions','distributions','Organiser, préparer et suivre les distributions aux bénéficiaires.');
?>
<div class="m-toolbar"><form class="m-filter" method="get"><input name="q" value="<?=e($q)?>" placeholder="Rechercher lieu ou description"><select name="statut"><option value="">Tous les statuts</option><?php foreach(['PLANIFIEE','EN_COURS','TERMINEE','ANNULEE'] as $x):?><option value="<?=$x?>" <?=($st===$x?'selected':'')?>><?=$x?></option><?php endforeach?></select><button class="m-btn m-btn-primary">Filtrer</button><a class="m-btn" href="index.php">Réinitialiser</a></form><a class="m-btn m-btn-primary" href="form.php">+ Organiser une distribution</a></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Date</th><th>Lieu</th><th>Ressources</th><th>Bénéficiaires</th><th>Statut</th><th>Organisateur</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['date_distribution'])?></td><td><?=e($r['lieu']??'—')?></td><td><?=$r['nb_ressources']?></td><td><?=$r['nb_benef']?></td><td><?=e($r['statut'])?></td><td><?=e($r['organisateur']??'—')?></td><td class="m-actions"><a class="m-btn" href="voir.php?id=<?=$r['id_distribution']?>">Dossier</a><?php if($r['statut']==='PLANIFIEE'):?><a class="m-btn" href="form.php?id=<?=$r['id_distribution']?>">Modifier</a><?php endif?></td></tr><?php endforeach?>
<?php if(!$rows):?><tr><td colspan="7" class="m-empty">Aucune distribution.</td></tr><?php endif?>
</tbody></table></div><p><?=count($rows)?> distribution(s)</p></div>
<?php module_footer();