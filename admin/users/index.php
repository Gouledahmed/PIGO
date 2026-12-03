<?php
declare(strict_types=1);
require_once __DIR__ . '/../../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo=getPDO();
$q=trim((string)($_GET['q']??''));
$role=(int)($_GET['role']??0);
$status=(string)($_GET['status']??'');
$roles=$pdo->query("SELECT id_role, nom_role FROM `ROLE` ORDER BY nom_role")->fetchAll();
$sql="SELECT u.id_utilisateur,u.nom,u.prenom,u.email,u.telephone,u.statut,u.date_creation,
       GROUP_CONCAT(r.nom_role ORDER BY r.nom_role SEPARATOR ', ') AS roles,
       GROUP_CONCAT(r.id_role ORDER BY r.id_role SEPARATOR ',') AS role_ids
       FROM UTILISATEUR u LEFT JOIN POSSEDER p ON p.id_utilisateur=u.id_utilisateur
       LEFT JOIN `ROLE` r ON r.id_role=p.id_role WHERE 1=1";
$params=[];
if($q!==''){ $sql.=" AND (u.nom LIKE :q OR u.prenom LIKE :q OR u.email LIKE :q OR u.telephone LIKE :q)"; $params['q']="%$q%"; }
if($role>0){ $sql.=" AND EXISTS(SELECT 1 FROM POSSEDER px WHERE px.id_utilisateur=u.id_utilisateur AND px.id_role=:role)"; $params['role']=$role; }
if(in_array($status,['ACTIF','INACTIF'],true)){ $sql.=" AND u.statut=:status"; $params['status']=$status; }
$sql.=" GROUP BY u.id_utilisateur ORDER BY u.date_creation DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$users=$stmt->fetchAll();
$pageTitle='Gestion des utilisateurs';$activeMenu='users.all';
require __DIR__.'/../../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?=e(BASE_URL)?>/assets/css/users.css">
<section class="users-page">
<header class="users-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Gestion des utilisateurs</h1><p class="muted">Comptes, rôles et accès de la plateforme.</p></div><a class="u-btn primary" href="<?=e(BASE_URL)?>/admin/users/form.php">＋ Ajouter un utilisateur</a></header>
<div class="users-toolbar">
<form method="get" class="filter-form">
<input name="q" value="<?=e($q)?>" placeholder="Rechercher nom, prénom, email, téléphone…" aria-label="Recherche">
<select name="role"><option value="0">Tous les rôles</option><?php foreach($roles as $r):?><option value="<?=$r['id_role']?>" <?=$role===(int)$r['id_role']?'selected':''?>><?=e($r['nom_role'])?></option><?php endforeach;?></select>
<select name="status"><option value="">Tous les statuts</option><option value="ACTIF" <?=$status==='ACTIF'?'selected':''?>>Actif</option><option value="INACTIF" <?=$status==='INACTIF'?'selected':''?>>Inactif</option></select>
<button class="u-btn" type="submit">Filtrer</button><a class="u-btn light" href="index.php">Réinitialiser</a>
</form>
<div class="users-count"><?=count($users)?> compte(s)</div>
</div>
<div class="users-table-wrap"><table class="users-table"><thead><tr><th>Utilisateur</th><th>Contact</th><th>Rôle(s)</th><th>Statut</th><th>Créé le</th><th>Actions</th></tr></thead><tbody>
<?php if(!$users):?><tr><td colspan="6" class="empty">Aucun utilisateur correspondant.</td></tr><?php endif;?>
<?php foreach($users as $u):?><tr><td><strong><?=e($u['prenom'].' '.$u['nom'])?></strong><small>ID #<?=$u['id_utilisateur']?></small></td><td><?=e($u['email'])?><small><?=e($u['telephone']??'—')?></small></td><td><?=e($u['roles']?:'Aucun rôle')?></td><td><span class="status <?= $u['statut']==='ACTIF'?'active':'inactive'?>"><?=e($u['statut'])?></span></td><td><?=e(date('d/m/Y',strtotime($u['date_creation'])))?></td><td class="actions"><a class="u-btn small" href="form.php?id=<?=$u['id_utilisateur']?>">Modifier</a><?php if((int)$u['id_utilisateur']!==(int)currentUser()['id']):?><form method="post" action="toggle.php" onsubmit="return confirm('Confirmer le changement de statut de ce compte ?')"><?=csrfField()?><input type="hidden" name="id" value="<?=$u['id_utilisateur']?>"><button class="u-btn small <?=$u['statut']==='ACTIF'?'danger':'success'?>" type="submit"><?=$u['statut']==='ACTIF'?'Désactiver':'Activer'?></button></form><?php else:?><span class="muted">Compte courant</span><?php endif;?></td></tr><?php endforeach;?>
</tbody></table></div>
<div class="users-bottom-links"><a href="roles.php">⚙ Gérer les rôles et permissions</a></div>
</section>
<?php require __DIR__.'/../../includes/layout_end.php';?>
