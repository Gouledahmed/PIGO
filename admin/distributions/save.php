<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if($_SERVER['REQUEST_METHOD']!=='POST') {header('Location: index.php');exit;}
module_csrf_check();
$pdo=getPDO();$id=(int)($_POST['id']??0);$date=trim($_POST['date_distribution']??'');$lieu=trim($_POST['lieu']??'');$desc=trim($_POST['description']??'');
if(!$date||!$lieu){exit('Date et lieu obligatoires.');}
$user=currentUser();
// auth.php expose l'identifiant de session sous la clé 'id'.
$uid=(int)($user['id']??$user['id_utilisateur']??0);
if(!$uid) exit('Utilisateur connecté introuvable.');
try{
 if($id){$s=$pdo->prepare("UPDATE DISTRIBUTION SET date_distribution=?,lieu=?,description=? WHERE id_distribution=? AND statut='PLANIFIEE'");$s->execute([$date,$lieu,$desc,$id]);}
 else{$s=$pdo->prepare("INSERT INTO DISTRIBUTION(date_distribution,lieu,description,statut,id_utilisateur) VALUES(?,?,?,'PLANIFIEE',?)");$s->execute([$date,$lieu,$desc,$uid]);$id=(int)$pdo->lastInsertId();}
 header('Location: voir.php?id='.$id);exit;
}catch(Throwable $e){http_response_code(500);exit('Erreur lors de l’enregistrement : '.e($e->getMessage()));}
