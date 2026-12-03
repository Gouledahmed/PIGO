<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
$pdo=getPDO();$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT d.*,CONCAT(u.prenom,' ',u.nom) organisateur FROM DISTRIBUTION d LEFT JOIN UTILISATEUR u ON u.id_utilisateur=d.id_utilisateur WHERE d.id_distribution=?");$s->execute([$id]);$d=$s->fetch();if(!$d){http_response_code(404);exit('Distribution introuvable');}
$resources=$pdo->prepare("SELECT dd.*,r.nom,r.unite,r.quantite_stock FROM DETAIL_DISTRIBUTION dd JOIN RESSOURCE r ON r.id_ressource=dd.id_ressource WHERE dd.id_distribution=?");$resources->execute([$id]);$resources=$resources->fetchAll();
$benef=$pdo->prepare("SELECT bd.*,b.id_beneficiaire,u.nom,u.prenom FROM BENEFICIAIRE_DISTRIBUTION bd JOIN BENEFICIAIRE b ON b.id_beneficiaire=bd.id_beneficiaire JOIN UTILISATEUR u ON u.id_utilisateur=b.id_utilisateur WHERE bd.id_distribution=? ORDER BY u.nom,u.prenom");$benef->execute([$id]);$benef=$benef->fetchAll();
$available=$pdo->query("SELECT id_ressource,nom,unite,quantite_stock FROM RESSOURCE WHERE statut='ACTIVE' ORDER BY nom")->fetchAll();
$bs=$pdo->query("SELECT b.id_beneficiaire,u.nom,u.prenom FROM BENEFICIAIRE b JOIN UTILISATEUR u ON u.id_utilisateur=b.id_utilisateur ORDER BY u.nom,u.prenom")->fetchAll();
module_header('Dossier de distribution','distributions','Suivi de la distribution.');
?>
<div class="m-toolbar"><a class="m-btn" href="index.php">← Liste</a><?php if($d['statut']==='PLANIFIEE'):?><a class="m-btn" href="form.php?id=<?=$id?>">Modifier</a><?php endif?></div>
<div class="m-card"><h2><?=e($d['lieu'])?></h2><p><strong>Date :</strong> <?=e($d['date_distribution'])?></p><p><strong>Statut :</strong> <?=e($d['statut'])?></p><p><strong>Organisateur :</strong> <?=e($d['organisateur']??'')?></p><p><?=e($d['description']??'')?></p></div>
<div class="m-card"><h3>Ressources prévues</h3><form method="post" action="resource.php" class="m-form"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id_distribution" value="<?=$id?>"><div class="m-grid"><label>Ressource<select name="id_ressource" required><?php foreach($available as $r):?><option value="<?=$r['id_ressource']?>"><?=e($r['nom'].' — stock : '.$r['quantite_stock'].' '.$r['unite'])?></option><?php endforeach?></select></label><label>Quantité à distribuer<input required type="number" step="0.001" min="0.001" name="quantite"></label></div><button class="m-btn m-btn-primary" <?=($d['statut']!=='PLANIFIEE'?'disabled':'')?>>Ajouter ressource</button></form>
<div class="m-table-scroll"><table class="m-table"><thead><tr><th>Ressource</th><th>Quantité prévue</th><th>Unité</th><th>Stock actuel</th><th></th></tr></thead><tbody><?php foreach($resources as $r):?><tr><td><?=e($r['nom'])?></td><td><?=e((string)$r['quantite'])?></td><td><?=e($r['unite'])?></td><td><?=e((string)$r['quantite_stock'])?></td><td><?php if($d['statut']==='PLANIFIEE'):?><form method="post" action="resource.php" onsubmit="return confirm('Retirer cette ressource ?')"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id_distribution" value="<?=$id?>"><input type="hidden" name="id_ressource" value="<?=$r['id_ressource']?>"><input type="hidden" name="remove" value="1"><button class="m-btn">Retirer</button></form><?php endif?></td></tr><?php endforeach?></tbody></table></div></div>
<div class="m-card"><h3>Bénéficiaires</h3><form method="post" action="beneficiary.php" class="m-form"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id_distribution" value="<?=$id?>"><label>Bénéficiaire<select name="id_beneficiaire" required><?php foreach($bs as $b):?><option value="<?=$b['id_beneficiaire']?>"><?=e(trim($b['prenom'].' '.$b['nom']))?> (ID <?=$b['id_beneficiaire']?>)</option><?php endforeach?></select></label><button class="m-btn m-btn-primary" <?=($d['statut']!=='PLANIFIEE'?'disabled':'')?>>Ajouter bénéficiaire</button></form>
<table class="m-table"><thead><tr><th>Bénéficiaire</th><th>Réception</th><th>Date réception</th><th>Commentaire</th><th></th></tr></thead><tbody><?php foreach($benef as $b):?><tr><td><?=e(trim($b['prenom'].' '.$b['nom']))?> <small>(ID <?=$b['id_beneficiaire']?>)</small></td><td colspan="3">
<form method="post" action="reception_update.php" class="m-form">
<input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>">
<input type="hidden" name="id_distribution" value="<?=$id?>">
<input type="hidden" name="id_beneficiaire" value="<?=$b['id_beneficiaire']?>">
<div class="m-grid">
<label>Statut de réception
<select name="statut_reception">
<option value="PREVU" <?=($b['statut_reception']==='PREVU'?'selected':'')?>>Prévu</option>
<option value="RECU" <?=($b['statut_reception']==='RECU'?'selected':'')?>>Reçu</option>
<option value="NON_RECU" <?=($b['statut_reception']==='NON_RECU'?'selected':'')?>>Non reçu</option>
</select></label>
<label>Date de réception
<input type="datetime-local" name="date_reception" value="<?=!empty($b['date_reception'])?e(date('Y-m-d\\TH:i',strtotime($b['date_reception']))):''?>">
</label>
<label>Commentaire
<input type="text" name="commentaire" value="<?=e($b['commentaire']??'')?>" placeholder="Commentaire facultatif">
</label>
</div>
<button class="m-btn m-btn-primary">Enregistrer le suivi</button>
</form>
</td><td><?php if($d['statut']!=='TERMINEE'):?><form method="post" action="beneficiary.php"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id_distribution" value="<?=$id?>"><input type="hidden" name="id_beneficiaire" value="<?=$b['id_beneficiaire']?>"><input type="hidden" name="remove" value="1"><button class="m-btn">Retirer</button></form><?php endif?></td></tr><?php endforeach?></tbody></table></div>
<?php if($d['statut']==='PLANIFIEE' && count($resources)>0 && count($benef)>0):?><div class="m-card"><form method="post" action="finalize.php" onsubmit="return confirm('Confirmer la distribution ? Le stock sera diminué et les mouvements seront enregistrés. Cette action est irréversible.')"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><input type="hidden" name="id" value="<?=$id?>"><button class="m-btn m-btn-primary">Finaliser la distribution</button></form></div><?php endif?>
<?php module_footer();