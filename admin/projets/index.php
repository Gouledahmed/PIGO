<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO();
$q=trim($_GET['q']??''); $status=trim($_GET['statut']??'');
$where = [];
$params = [];

// Construire les filtres uniquement lorsqu'ils sont renseignés.
// Cela évite les paramètres PDO répétés, source de SQLSTATE[HY093].
if ($q !== '') {
    $where[] = '(p.nom_projet LIKE :q1 OR p.description LIKE :q2 OR p.objectif LIKE :q3)';
    $like = '%' . $q . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}
if ($status !== '') {
    $where[] = 'p.statut = :statut';
    $params['statut'] = $status;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT p.*, CONCAT(u.prenom,' ',u.nom) responsable,
(SELECT COUNT(*) FROM ACTIVITE a WHERE a.id_projet=p.id_projet) nb_activites
FROM PROJET p LEFT JOIN UTILISATEUR u ON u.id_utilisateur=p.id_utilisateur_responsable
$whereSql
ORDER BY p.date_debut DESC, p.id_projet DESC";
$s = $pdo->prepare($sql);
$s->execute($params);
$rows = $s->fetchAll();
module_header('Gestion des projets','projects','Créer, suivre et organiser les projets de l’ONG.');
?>
<div class="m-toolbar"><form class="m-filter" method="get"><input name="q" placeholder="Rechercher un projet..." value="<?=e($q)?>"><select name="statut"><option value="">Tous les statuts</option><?php foreach(['PLANIFIE','EN_COURS','SUSPENDU','TERMINE','ANNULE'] as $x):?><option value="<?=$x?>" <?=($status===$x?'selected':'')?>><?=$x?></option><?php endforeach?></select><button class="m-btn m-btn-primary">Filtrer</button><a class="m-btn" href="index.php">Réinitialiser</a></form><a class="m-btn m-btn-primary" href="form.php">+ Nouveau projet</a></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Projet</th><th>Dates</th><th>Budget</th><th>Responsable</th><th>Statut</th><th>Avancement</th><th>Activités</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><strong><?=e($r['nom_projet'])?></strong><div class="m-muted"><?=e(mb_strimwidth((string)$r['description'],0,90,'…'))?></div></td><td><?=e($r['date_debut']??'—')?> → <?=e($r['date_fin']??'—')?></td><td><?=number_format((float)$r['budget_previsionnel'],2,',',' ')?> </td><td><?=e($r['responsable']??'Non assigné')?></td><td><?=e($r['statut'])?></td><td><div><?=number_format((float)$r['taux_avancement'],0)?>%</div><progress value="<?=e((string)$r['taux_avancement'])?>" max="100"></progress></td><td><?=$r['nb_activites']?></td><td class="m-actions"><a class="m-btn" href="voir.php?id=<?=$r['id_projet']?>">Dossier</a><a class="m-btn" href="form.php?id=<?=$r['id_projet']?>">Modifier</a><form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce projet et ses activités ?')"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id" value="<?=$r['id_projet']?>"><button class="m-btn">Supprimer</button></form></td></tr><?php endforeach?>
<?php if(!$rows):?><tr><td colspan="8" class="m-empty">Aucun projet trouvé.</td></tr><?php endif?>
</tbody></table></div><p><?=count($rows)?> projet(s)</p></div>
<?php module_footer();