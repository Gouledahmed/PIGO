<?php
declare(strict_types=1);
require_once __DIR__.'/../../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo=getPDO();$roles=$pdo->query("SELECT id_role,nom_role,description FROM `ROLE` ORDER BY nom_role")->fetchAll();$rights=$pdo->query("SELECT id_droit,nom_droit,description,module FROM DROIT ORDER BY module,nom_droit")->fetchAll();
$selectedRole=(int)($_GET['role']??($_POST['role']??($roles[0]['id_role']??0)));$msg='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrf($_POST['csrf_token']??null))$error='Jeton de sécurité invalide.';
 else{$ids=array_values(array_unique(array_map('intval',(array)($_POST['rights']??[]))));$pdo->beginTransaction();try{$pdo->prepare("DELETE FROM AUTORISER WHERE id_role=?")->execute([$selectedRole]);$ins=$pdo->prepare("INSERT INTO AUTORISER(id_role,id_droit) VALUES(?,?)");foreach($ids as $rid){$ins->execute([$selectedRole,$rid]);}$pdo->commit();$msg='Permissions enregistrées.';}catch(Throwable $e){$pdo->rollBack();$error='Erreur lors de l’enregistrement : '.$e->getMessage();}}
}
$st=$pdo->prepare("SELECT id_droit FROM AUTORISER WHERE id_role=?");$st->execute([$selectedRole]);$checked=array_map('intval',$st->fetchAll(PDO::FETCH_COLUMN));
$pageTitle='Rôles et permissions';$activeMenu='users.permissions';require __DIR__.'/../../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?=e(BASE_URL)?>/assets/css/users.css">
<section class="users-page"><header class="users-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Rôles & permissions</h1><p class="muted">Attribuez les droits disponibles à chaque rôle.</p></div><a class="u-btn light" href="index.php">← Utilisateurs</a></header>
<?php if($msg):?><div class="alert alert-success"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<form method="get" class="role-select-form"><label>Rôle à configurer<select name="role" onchange="this.form.submit()"><?php foreach($roles as $r):?><option value="<?=$r['id_role']?>" <?=$selectedRole===(int)$r['id_role']?'selected':''?>><?=e($r['nom_role'])?></option><?php endforeach;?></select></label></form>
<?php if(!$rights):?><div class="empty-card"><strong>Aucun droit n'est encore défini dans DROIT.</strong><p>La structure est prête, mais il faut créer les droits fonctionnels avant de pouvoir les attribuer.</p></div><?php else:?><form method="post"><?=csrfField()?><input type="hidden" name="role" value="<?=$selectedRole?>"><div class="rights-grid"><?php foreach($rights as $right):?><label class="right-card"><input type="checkbox" name="rights[]" value="<?=$right['id_droit']?>" <?=in_array((int)$right['id_droit'],$checked,true)?'checked':''?>><span><strong><?=e($right['nom_droit'])?></strong><small><?=e($right['module']??'Module')?> · <?=e($right['description']??'')?></small></span></label><?php endforeach;?></div><div class="form-actions"><button class="u-btn primary" type="submit">Enregistrer les permissions</button></div></form><?php endif;?>
<p class="permission-warning"><strong>Important :</strong> à ce stade, les permissions sont enregistrées dans AUTORISER. Les pages PHP doivent ensuite appeler un contrôle de permission pour appliquer ces droits; le rôle seul protège actuellement les espaces.</p>
</section><?php require __DIR__.'/../../includes/layout_end.php';?>
