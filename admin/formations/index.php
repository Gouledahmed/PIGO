<?php
require_once __DIR__.'/../modules_common.php';
$pdo=getPDO(); $q=trim($_GET['q']??''); $st=trim($_GET['statut']??'');
$sql="SELECT f.*,
(SELECT COUNT(*) FROM INSCRIPTION_FORMATION i WHERE i.id_formation=f.id_formation) AS nv,
(SELECT COUNT(*) FROM PARTICIPATION_FORMATION_BENEFICIAIRE b WHERE b.id_formation=f.id_formation) AS nb
FROM FORMATION f";
$where=[]; $params=[];
if ($q !== '') {
    $where[]="(f.titre LIKE :titre OR f.description LIKE :description OR f.lieu LIKE :lieu)";
    $like="%".$q."%";
    $params[':titre']=$like;
    $params[':description']=$like;
    $params[':lieu']=$like;
}
if ($st !== '') {
    $where[]="f.statut = :statut";
    $params[':statut']=$st;
}
if ($where) $sql .= " WHERE ".implode(" AND ",$where);
$sql .= " ORDER BY f.date_debut DESC";
$s=$pdo->prepare($sql);
$s->execute($params);
$rows=$s->fetchAll();
module_header('Formations','formations','Créer et suivre les formations et leurs participants.');
?>
<div class="m-toolbar"><form class="m-filter" method="get"><input name="q" value="<?=e($q)?>" placeholder="Recherche formation"><select name="statut"><option value="">Tous</option><?php foreach(['PLANIFIEE','EN_COURS','TERMINEE','ANNULEE'] as $x):?><option <?=$st===$x?'selected':''?>><?=$x?></option><?php endforeach?></select><button class="m-btn m-btn-primary">Filtrer</button></form><a class="m-btn m-btn-primary" href="form.php">+ Nouvelle formation</a></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Formation</th><th>Dates</th><th>Lieu</th><th>Capacité</th><th>Statut</th><th>Bénévoles</th><th>Bénéficiaires</th><th></th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><b><?=e($r['titre'])?></b><div class="m-muted"><?=e($r['description']??'')?></div></td><td><?=e($r['date_debut']??'—')?> → <?=e($r['date_fin']??'—')?></td><td><?=e($r['lieu']??'—')?></td><td><?=e((string)($r['capacite']??'—'))?></td><td><?=e($r['statut'])?></td><td><?=$r['nv']?></td><td><?=$r['nb']?></td><td><a class="m-btn" href="voir.php?id=<?=$r['id_formation']?>">Dossier</a><a class="m-btn" href="form.php?id=<?=$r['id_formation']?>">Modifier</a></td></tr><?php endforeach?><?php if(!$rows):?><tr><td colspan="8">Aucune formation.</td></tr><?php endif?></tbody></table></div></div>
<?php module_footer();