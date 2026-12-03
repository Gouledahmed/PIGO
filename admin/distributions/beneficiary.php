<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if($_SERVER['REQUEST_METHOD']!=='POST')exit('Requête invalide'); module_csrf_check();
$pdo=getPDO();$id=(int)($_POST['id_distribution']??0);$bid=(int)($_POST['id_beneficiaire']??0);
$s=$pdo->prepare("SELECT statut FROM DISTRIBUTION WHERE id_distribution=?");$s->execute([$id]);if($s->fetchColumn()!=='PLANIFIEE')exit('Distribution non modifiable.');
if(isset($_POST['remove']))$pdo->prepare('DELETE FROM BENEFICIAIRE_DISTRIBUTION WHERE id_distribution=? AND id_beneficiaire=?')->execute([$id,$bid]);
else $pdo->prepare("INSERT INTO BENEFICIAIRE_DISTRIBUTION(id_distribution,id_beneficiaire) VALUES(?,?)")->execute([$id,$bid]);
header('Location: voir.php?id='.$id);exit;
