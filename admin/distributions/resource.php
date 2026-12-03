<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if($_SERVER['REQUEST_METHOD']!=='POST')exit('Requête invalide'); module_csrf_check();
$pdo=getPDO();$id=(int)($_POST['id_distribution']??0);$rid=(int)($_POST['id_ressource']??0);
$s=$pdo->prepare("SELECT statut FROM DISTRIBUTION WHERE id_distribution=?");$s->execute([$id]);if($s->fetchColumn()!=='PLANIFIEE')exit('Distribution non modifiable.');
if(isset($_POST['remove'])){$pdo->prepare('DELETE FROM DETAIL_DISTRIBUTION WHERE id_distribution=? AND id_ressource=?')->execute([$id,$rid]);}
else{$qty=(float)($_POST['quantite']??0);if($qty<=0)exit('Quantité invalide.');$s=$pdo->prepare('SELECT quantite_stock FROM RESSOURCE WHERE id_ressource=?');$s->execute([$rid]);if($s->fetchColumn()===false)exit('Ressource introuvable.');$pdo->prepare('INSERT INTO DETAIL_DISTRIBUTION(id_distribution,id_ressource,quantite) VALUES(?,?,?) ON DUPLICATE KEY UPDATE quantite=VALUES(quantite)')->execute([$id,$rid,$qty]);}
header('Location: voir.php?id='.$id);exit;
