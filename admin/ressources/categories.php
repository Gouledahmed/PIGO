<?php
require_once __DIR__.'/_common.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{r_post_check();$name=trim($_POST['nom']??'');$desc=trim($_POST['description']??'');if($name==='')throw new RuntimeException('Nom de catégorie obligatoire.');$pdo->prepare('INSERT INTO CATEGORIE_RESSOURCE(nom_categorie,description) VALUES(?,?)')->execute([$name,$desc?:null]);module_flash('Catégorie ajoutée.');header('Location: /PIGO/admin/ressources/categories.php');exit;}catch(Throwable $e){$err=$e->getMessage();}}
$rows=$pdo->query('SELECT c.*, (SELECT COUNT(*) FROM RESSOURCE r WHERE r.id_categorie=c.id_categorie) nb FROM CATEGORIE_RESSOURCE c ORDER BY c.nom_categorie')->fetchAll();
module_header('Catégories de ressources','resources.categories','Gestion des catégories.');
?>
<div class="m-card"><?php if($err):?><div class="m-alert"><?=e($err)?></div><?php endif;?><form method="post" class="m-form"><?=csrfField()?><div class="m-grid"><label>Nom *<input name="nom" required></label><label>Description<input name="description"></label></div><button class="m-btn primary">Ajouter catégorie</button></form></div>
<div class="m-card"><div class="m-table-scroll"><table class="m-table"><thead><tr><th>Catégorie</th><th>Description</th><th>Ressources</th></tr></thead><tbody><?php foreach($rows as $c):?><tr><td><?=e($c['nom_categorie'])?></td><td><?=e($c['description']??'')?></td><td><?=$c['nb']?></td></tr><?php endforeach;?></tbody></table></div></div><?php module_footer();?>
