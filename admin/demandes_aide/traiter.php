<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
module_csrf_check();
$id=(int)($_POST['id']??0);$statut=trim($_POST['statut']??'');$commentaire=trim($_POST['commentaire']??'');
$allowed=['EN_ATTENTE','APPROUVEE','REFUSEE','TRAITEE'];
if($id<1||!in_array($statut,$allowed,true)){http_response_code(400);exit('Données invalides.');}
$check=$pdo->prepare('SELECT id_demande FROM DEMANDE_AIDE WHERE id_demande=?');$check->execute([$id]);if(!$check->fetchColumn()){http_response_code(404);exit('Demande introuvable.');}
$dateTraitement=($statut==='EN_ATTENTE')?null:date('Y-m-d H:i:s');
$u=$pdo->prepare('UPDATE DEMANDE_AIDE SET statut=?,date_traitement=?,commentaire_traitement=?,id_utilisateur_traitement=NULL WHERE id_demande=?');$u->execute([$statut,$dateTraitement,$commentaire!==''?$commentaire:null,$id]);
module_flash('La demande a été mise à jour.');header('Location: voir.php?id='.$id);exit;
