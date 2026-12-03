<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo = getPDO();
$q = trim($_GET['q'] ?? '');
$project = (int)($_GET['projet'] ?? 0);
$status = trim($_GET['statut'] ?? '');

$sql = "SELECT a.*, p.nom_projet, CONCAT(u.prenom,' ',u.nom) responsable,
        (SELECT COUNT(*) FROM PARTICIPATION_BENEVOLE pb WHERE pb.id_activite=a.id_activite) nb_benevoles,
        (SELECT COUNT(*) FROM PARTICIPATION_BENEFICIAIRE pn WHERE pn.id_activite=a.id_activite) nb_benef
        FROM ACTIVITE a
        JOIN PROJET p ON p.id_projet=a.id_projet
        LEFT JOIN UTILISATEUR u ON u.id_utilisateur=a.id_utilisateur_responsable";
$conditions = [];
$params = [];

if ($q !== '') {
    $conditions[] = "(a.nom_activite LIKE :q_nom OR a.description LIKE :q_desc OR p.nom_projet LIKE :q_projet)";
    $like = '%' . $q . '%';
    $params[':q_nom'] = $like;
    $params[':q_desc'] = $like;
    $params[':q_projet'] = $like;
}
if ($project > 0) {
    $conditions[] = "a.id_projet = :projet";
    $params[':projet'] = $project;
}
if ($status !== '') {
    $conditions[] = "a.statut = :statut";
    $params[':statut'] = $status;
}
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY a.date_debut, a.id_activite";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$projects = $pdo->query('SELECT id_projet, nom_projet FROM PROJET ORDER BY nom_projet')->fetchAll(PDO::FETCH_ASSOC);
module_header('Gestion des activités','activities','Planifier les activités, affecter les bénévoles et suivre les participants.');
?>
<div class="m-toolbar"><form class="m-filter" method="get"><input name="q" placeholder="Rechercher..." value="<?=e($q)?>"><select name="projet"><option value="0">Tous les projets</option><?php foreach($projects as $p):?><option value="<?=$p['id_projet']?>" <?=($project===$p['id_projet']?'selected':'')?>><?=e($p['nom_projet'])?></option><?php endforeach?></select><select name="statut"><option value="">Tous les statuts</option><?php foreach(['PLANIFIEE','EN_COURS','TERMINEE','ANNULEE'] as $v):?><option value="<?=$v?>" <?=$status===$v?'selected':''?>><?=$v?></option><?php endforeach?></select><button class="m-btn m-btn-primary">Filtrer</button><a class="m-btn" href="index.php">Reset</a></form><a class="m-btn m-btn-primary" href="form.php">+ Activité</a><a class="m-btn" href="calendrier.php">Calendrier</a></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Activité</th><th>Projet</th><th>Date</th><th>Responsable</th><th>Statut</th><th>Bénévoles</th><th>Bénéficiaires</th><th>Actions</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><b><?=e($r['nom_activite'])?></b></td><td><?=e($r['nom_projet'])?></td><td><?=e($r['date_debut']??'—')?> → <?=e($r['date_fin']??'—')?></td><td><?=e($r['responsable']??'—')?></td><td><?=e($r['statut'])?></td><td><?=$r['nb_benevoles']?></td><td><?=$r['nb_benef']?></td><td class="m-actions"><a class="m-btn" href="voir.php?id=<?=$r['id_activite']?>">Dossier</a><a class="m-btn" href="form.php?id=<?=$r['id_activite']?>">Modifier</a></td></tr><?php endforeach?><?php if(!$rows):?><tr><td colspan="8">Aucune activité.</td></tr><?php endif?></tbody></table></div><p><?=count($rows)?> activité(s)</p></div>
<?php module_footer();