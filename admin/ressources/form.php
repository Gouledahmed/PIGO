<?php
require_once __DIR__.'/_common.php';
$id=(int)($_GET['id']??0);
$r=['nom'=>'','id_categorie'=>'','description'=>'','unite'=>'unité','quantite_stock'=>'0.000','seuil_alerte'=>'0.000','statut'=>'ACTIVE'];
if($id){$s=$pdo->prepare('SELECT * FROM RESSOURCE WHERE id_ressource=?');$s->execute([$id]);$r=$s->fetch();if(!$r){http_response_code(404);exit('Ressource introuvable');}}
$cats=$pdo->query('SELECT * FROM CATEGORIE_RESSOURCE ORDER BY nom_categorie')->fetchAll();$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{r_post_check();$nom=trim($_POST['nom']??'');$cat=(int)($_POST['cat']??0);$unit=trim($_POST['unite']??'');$min=(float)($_POST['seuil']??0);$desc=trim($_POST['description']??'');$statut=$_POST['statut']??'ACTIVE';
 if($nom===''||$cat<=0||$unit===''||$min<0||!in_array($statut,['ACTIVE','INACTIVE'],true))throw new RuntimeException('Vérifiez les champs obligatoires.');
 if($id){$pdo->prepare('UPDATE RESSOURCE SET nom=?,id_categorie=?,description=?,unite=?,seuil_alerte=?,statut=?,actif=? WHERE id_ressource=?')->execute([$nom,$cat,$desc,$unit,$min,$statut,$statut==='ACTIVE'?1:0,$id]);}
 else{$pdo->prepare('INSERT INTO RESSOURCE(nom,id_categorie,description,unite,seuil_alerte,statut,actif) VALUES(?,?,?,?,?,?,?)')->execute([$nom,$cat,$desc,$unit,$min,$statut,$statut==='ACTIVE'?1:0]);$id=(int)$pdo->lastInsertId();}
 module_flash('Ressource enregistrée.');header('Location: /PIGO/admin/ressources/index.php');exit;
 }catch(Throwable $e){$err=$e->getMessage();}
}
module_header($id?'Modifier une ressource':'Nouvelle ressource','resources.list');
?>
<div class="m-card"><?php if($err):?><div class="m-alert"><?=e($err)?></div><?php endif;?><form method="post" class="m-form"><?=csrfField()?><div class="m-grid"><label>Nom *<input name="nom" required value="<?=e($r['nom'])?>"></label><label>Catégorie *<select name="cat" required><option value="">Choisir</option><?php foreach($cats as $c):?><option value="<?=$c['id_categorie']?>" <?=$r['id_categorie']==$c['id_categorie']?'selected':''?>><?=e($c['nom_categorie'])?></option><?php endforeach;?></select></label><label>Unité *<input name="unite" required value="<?=e($r['unite'])?>"></label><label>Seuil d'alerte<input type="number" step="0.001" min="0" name="seuil" value="<?=e((string)$r['seuil_alerte'])?>"></label><label>Statut<select name="statut"><option value="ACTIVE" <?=$r['statut']==='ACTIVE'?'selected':''?>>Active</option><option value="INACTIVE" <?=$r['statut']==='INACTIVE'?'selected':''?>>Inactive</option></select></label><label>Description<textarea name="description"><?=e($r['description']??'')?></textarea></label></div><p class="m-muted">Le stock initial doit être ajouté via un mouvement d'entrée pour conserver l'historique.</p><div class="m-form-actions"><button class="m-btn primary">Enregistrer</button><a class="m-btn secondary" href="index.php">Annuler</a></div></form></div><?php module_footer();?>
