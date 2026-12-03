<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO();$id=(int)($_GET['id']??0);$row=null;
if($id){$s=$pdo->prepare('SELECT * FROM PROJET WHERE id_projet=?');$s->execute([$id]);$row=$s->fetch();if(!$row){http_response_code(404);exit('Projet introuvable');}}
$users=$pdo->query("SELECT id_utilisateur,prenom,nom FROM UTILISATEUR WHERE statut='ACTIF' ORDER BY nom,prenom")->fetchAll();
module_header($id?'Modifier le projet':'Nouveau projet','projects','Informations du projet.');
?>
<div class="m-card"><form method="post" action="save.php" class="m-form"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id" value="<?=$id?>">
<div class="m-grid"><label>Nom du projet *<input required maxlength="180" name="nom_projet" value="<?=e($row['nom_projet']??'')?>"></label><label>Responsable<select name="id_utilisateur_responsable"><option value="">— Aucun —</option><?php foreach($users as $u):?><option value="<?=$u['id_utilisateur']?>" <?=((int)($row['id_utilisateur_responsable']??0)===(int)$u['id_utilisateur']?'selected':'')?>><?=e($u['prenom'].' '.$u['nom'])?></option><?php endforeach?></select></label>
<label>Objectifs<textarea name="objectif" rows="3"><?=e($row['objectif']??'')?></textarea></label><label>Description<textarea name="description" rows="3"><?=e($row['description']??'')?></textarea></label>
<label>Budget prévisionnel<input type="number" min="0" step="0.01" name="budget_previsionnel" value="<?=e((string)($row['budget_previsionnel']??''))?>"></label><label>Avancement (%)<input type="number" min="0" max="100" step="1" name="taux_avancement" value="<?=e((string)($row['taux_avancement']??0))?>"></label>
<label>Date début<input type="date" name="date_debut" value="<?=e($row['date_debut']??'')?>"></label><label>Date fin<input type="date" name="date_fin" value="<?=e($row['date_fin']??'')?>"></label>
<label>Statut<select name="statut"><?php foreach(['PLANIFIE'=>'Planifié','EN_COURS'=>'En cours','SUSPENDU'=>'Suspendu','TERMINE'=>'Terminé','ANNULE'=>'Annulé'] as $v=>$l):?><option value="<?=$v?>" <?=($row['statut']??'PLANIFIE')===$v?'selected':''?>><?=$l?></option><?php endforeach?></select></label></div>
<div class="m-form-actions"><a class="m-btn" href="index.php">Annuler</a><button class="m-btn m-btn-primary">Enregistrer</button></div></form></div>
<?php module_footer();