<?php
declare(strict_types=1);
require_once __DIR__.'/../../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo=getPDO();
$roles=$pdo->query("SELECT id_role,nom_role,description FROM `ROLE` ORDER BY nom_role")->fetchAll();
$rights=$pdo->query("SELECT id_droit,nom_droit,description,module FROM DROIT ORDER BY module,nom_droit")->fetchAll();
$selectedRole=(int)($_GET['role']??($_POST['role']??($roles[0]['id_role']??0)));
$msg='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrf($_POST['csrf_token']??null)) $error='Jeton de sécurité invalide. Rechargez la page.';
 else {
  $roleExists=$pdo->prepare("SELECT COUNT(*) FROM `ROLE` WHERE id_role=?");$roleExists->execute([$selectedRole]);
  if(!$selectedRole||(int)$roleExists->fetchColumn()!==1){$error='Rôle invalide.';}
  else {
   $ids=array_values(array_unique(array_filter(array_map('intval',(array)($_POST['rights']??[])))));
   $validIds=[];
   if($ids){$ph=implode(',',array_fill(0,count($ids),'?'));$q=$pdo->prepare("SELECT id_droit FROM DROIT WHERE id_droit IN ($ph)");$q->execute($ids);$validIds=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));}
   $isAdminRole=$pdo->prepare("SELECT nom_role FROM `ROLE` WHERE id_role=?");$isAdminRole->execute([$selectedRole]);
   if($isAdminRole->fetchColumn()==='ADMINISTRATEUR'){$all=array_map('intval',array_column($rights,'id_droit'));$validIds=$all;} // l'administrateur garde toujours tous les droits
   try{$pdo->beginTransaction();$pdo->prepare("DELETE FROM AUTORISER WHERE id_role=?")->execute([$selectedRole]);$ins=$pdo->prepare("INSERT INTO AUTORISER(id_role,id_droit) VALUES(?,?)");foreach($validIds as $rightId)$ins->execute([$selectedRole,$rightId]);$pdo->commit();$msg='Permissions enregistrées avec succès.';}
   catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error='Impossible d’enregistrer les permissions. Vérifiez la base et réessayez.';}
  }
 }
}
$st=$pdo->prepare("SELECT id_droit FROM AUTORISER WHERE id_role=?");$st->execute([$selectedRole]);$checked=array_map('intval',$st->fetchAll(PDO::FETCH_COLUMN));
$groups=[];foreach($rights as $right)$groups[$right['module']??'Autres'][]=$right;
$pageTitle='Permissions';$activeMenu='users.permissions';require __DIR__.'/../../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?=e(BASE_URL)?>/assets/css/users.css">
<style>
.permission-page{max-width:1500px;margin:auto}.permission-head{display:flex;justify-content:space-between;gap:24px;align-items:flex-start;margin-bottom:30px}.permission-head h1{margin:0}.permission-toolbar{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:20px 0}.permission-toolbar select{min-width:320px;padding:13px;border:1px solid #d8e1ef;border-radius:12px;background:white}.permission-group{background:white;border:1px solid #dce4f1;border-radius:18px;padding:22px;margin:18px 0}.permission-group h2{margin:0 0 15px;color:#33927a;font-size:1.2rem}.permission-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px}.permission-item{display:flex;gap:12px;align-items:flex-start;padding:14px;border:1px solid #e2e8f2;border-radius:12px;cursor:pointer}.permission-item:hover{border-color:#4bd2b0;background:#fafefd}.permission-item input{margin-top:4px;accent-color:#25c099}.permission-item strong{display:block;font-size:.92rem}.permission-item small{display:block;color:#73819a;margin-top:4px}.permission-actions{display:flex;gap:10px;justify-content:flex-end;position:sticky;bottom:12px;margin-top:18px;background:#fff;border:1px solid #dce4f1;box-shadow:0 -4px 16px rgba(39, 94, 80, .08);padding:12px;border-radius:14px;z-index:5}.permission-actions button{border:0;border-radius:10px;padding:12px 20px;font-weight:700;cursor:pointer}.permission-actions .save{background:#28b894;color:white}.permission-actions .secondary{background:white;border:1px solid #d5deec;color:#34415b}.permission-alert{padding:14px 18px;border-radius:12px;margin:12px 0}.permission-alert.ok{background:#e9f8ef;color:#17663c}.permission-alert.err{background:#fff0f0;color:#9a2828}.permission-count{color:#75829a;font-size:.9rem}@media(max-width:700px){.permission-head{display:block}.permission-toolbar select{min-width:100%}}
</style>
<section class="users-page permission-page">
<header class="users-heading permission-head"><div><p class="eyebrow">ADMINISTRATION · SÉCURITÉ</p><h1>Permissions</h1><p class="muted">Cochez les droits d'accès de chaque rôle. Pour créer un rôle : menu Rôles.</p></div><a class="u-btn light" href="<?=e(BASE_URL)?>/admin/roles/index.php">← Rôles</a></header>
<?php if($msg):?><div class="permission-alert ok"><?=e($msg)?></div><?php endif;?><?php if($error):?><div class="permission-alert err"><?=e($error)?></div><?php endif;?>
<form method="get" class="permission-toolbar"><label><strong>Rôle à configurer&nbsp;: </strong><select name="role" onchange="this.form.submit()"><?php foreach($roles as $r):?><option value="<?= (int)$r['id_role']?>" <?=$selectedRole===(int)$r['id_role']?'selected':''?>><?=e($r['nom_role'])?></option><?php endforeach;?></select></label><span class="permission-count"><?=count($rights)?> permissions disponibles</span></form>
<?php if(!$roles):?><div class="empty-card">Aucun rôle trouvé dans la table ROLE.</div><?php elseif(!$rights):?><div class="empty-card"><strong>Catalogue vide.</strong><p>Importez d'abord <code>sql/01_catalogue_droits.sql</code> dans phpMyAdmin.</p></div><?php else:?>
<form method="post"><?=csrfField()?><input type="hidden" name="role" value="<?=$selectedRole?>">
<?php foreach($groups as $module=>$items):?><section class="permission-group"><h2><?=e($module)?> <small class="permission-count">(<?=count($items)?>)</small></h2><div class="permission-grid"><?php foreach($items as $right):?><label class="permission-item"><input type="checkbox" name="rights[]" value="<?= (int)$right['id_droit']?>" <?=in_array((int)$right['id_droit'],$checked,true)?'checked':''?>><span><strong><?=e($right['nom_droit'])?></strong><small><?=e($right['description']??'')?></small></span></label><?php endforeach;?></div></section><?php endforeach;?>
<div class="permission-actions"><button type="button" class="secondary" onclick="document.querySelectorAll('input[name=rights\\[\\]]').forEach(x=>x.checked=false)">Tout décocher</button><button type="button" class="secondary" onclick="document.querySelectorAll('input[name=rights\\[\\]]').forEach(x=>x.checked=true)">Tout cocher</button><button type="submit" class="save">💾 Enregistrer les permissions</button></div></form>
<?php endif;?>
</section>
<?php require __DIR__.'/../../includes/layout_end.php'; ?>
