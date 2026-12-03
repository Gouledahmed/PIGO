<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO();$id=(int)($_GET['id']??0);$row=null;
if($id){$s=$pdo->prepare('SELECT * FROM DISTRIBUTION WHERE id_distribution=?');$s->execute([$id]);$row=$s->fetch();if(!$row){http_response_code(404);exit('Distribution introuvable');}if($row['statut']!=='PLANIFIEE')exit('Une distribution commencée ou terminée ne peut plus être modifiée.');}
module_header($id?'Modifier la distribution':'Organiser une distribution','distributions','Définir le lieu, la date et les ressources prévues.');
?>
<div class="m-card"><form method="post" action="save.php" class="m-form"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id" value="<?=$id?>">
<div class="m-grid"><label>Date et heure *<input required type="datetime-local" name="date_distribution" value="<?=e(isset($row['date_distribution'])?date('Y-m-d\TH:i',strtotime($row['date_distribution'])):'')?>"></label><label>Lieu<input maxlength="255" name="lieu" required value="<?=e($row['lieu']??'')?>"></label><label>Description<textarea name="description" rows="4"><?=e($row['description']??'')?></textarea></label></div>
<div class="m-form-actions"><a class="m-btn" href="index.php">Annuler</a><button class="m-btn m-btn-primary">Enregistrer</button></div></form></div>
<?php module_footer();