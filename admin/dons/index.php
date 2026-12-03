<?php
declare(strict_types=1);
require_once __DIR__.'/../modules_common.php';
$q=trim((string)($_GET['q']??'')); $statut=trim((string)($_GET['statut']??'')); $type=trim((string)($_GET['type']??''));
$sql="SELECT d.*, CONCAT(u.prenom,' ',u.nom) donateur, r.numero_recu FROM DON d JOIN DONATEUR dt ON dt.id_donateur=d.id_donateur JOIN UTILISATEUR u ON u.id_utilisateur=dt.id_utilisateur LEFT JOIN RECU r ON r.id_don=d.id_don";
$where=[];$params=[];
if($q!==''){ $where[]="(u.nom LIKE :nom OR u.prenom LIKE :prenom OR u.email LIKE :email OR d.description LIKE :description)";$like='%'.$q.'%';$params=['nom'=>$like,'prenom'=>$like,'email'=>$like,'description'=>$like];}
if($statut!==''){ $where[]="d.statut=:statut";$params['statut']=$statut;}
if($type!==''){ $where[]="d.type_don=:type";$params['type']=$type;}
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' ORDER BY d.date_don DESC';
$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
module_header('Gestion des dons','donations.list','Enregistrement, historique et suivi des dons.');?>
<div class="m-card"><form method="get" class="m-form"><div class="m-grid"><label>Recherche<input name="q" value="<?=e($q)?>" placeholder="Donateur, email, description"></label><label>Type<select name="type"><option value="">Tous</option><option value="FINANCIER" <?=$type==='FINANCIER'?'selected':''?>>Financier</option><option value="MATERIEL" <?=$type==='MATERIEL'?'selected':''?>>Matériel</option></select></label><label>Statut<select name="statut"><option value="">Tous</option><?php foreach(['ENREGISTRE','VALIDE','ANNULE'] as $s):?><option <?=$statut===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></label></div><button class="m-btn primary">Filtrer</button> <a class="m-btn secondary" href="index.php">Réinitialiser</a></form></div>
<div class="m-card"><a class="m-btn primary" href="form.php">+ Enregistrer un don</a><div class="m-table-wrap"><table class="m-table"><thead><tr><th>Date</th><th>Donateur</th><th>Type</th><th>Montant</th><th>Description</th><th>Statut</th><th>Reçu</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['date_don'])?></td><td><?=e($r['donateur'])?></td><td><?=e($r['type_don'])?></td><td><?= $r['montant']!==null?number_format((float)$r['montant'],2,',',' '):'—'?></td><td><?=e(mb_strimwidth((string)$r['description'],0,70,'…'))?></td><td><?=e($r['statut'])?></td><td><?=e($r['numero_recu']??'—')?></td><td><a class="m-btn secondary" href="voir.php?id=<?=(int)$r['id_don']?>">Dossier</a></td></tr><?php endforeach;?>
</tbody></table></div><p><?=count($rows)?> don(s)</p></div><?php module_footer();?>