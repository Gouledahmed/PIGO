<?php
declare(strict_types=1);
require_once __DIR__.'/../modules_common.php';
$id=(int)($_GET['id_don']??0);$s=$pdo->prepare("SELECT * FROM DON WHERE id_don=? AND type_don='FINANCIER' AND statut='VALIDE' AND montant>0");$s->execute([$id]);$don=$s->fetch();if(!$don){http_response_code(400);exit('Seuls les dons financiers validés avec un montant positif peuvent recevoir un reçu.');}
$exists=$pdo->prepare("SELECT id_recu FROM RECU WHERE id_don=?");$exists->execute([$id]);if($exists->fetchColumn()){module_flash('Un reçu existe déjà pour ce don.');redirect('/admin/dons/voir.php?id='.$id);}
$numero='PIGO-'.date('Ymd').'-'.str_pad((string)$id,6,'0',STR_PAD_LEFT);$s=$pdo->prepare("INSERT INTO RECU(numero_recu,montant,description,id_don) VALUES(?,?,?,?)");$s->execute([$numero,$don['montant'],$don['description'],$id]);module_flash('Reçu émis : '.$numero);redirect('/admin/recus/voir.php?id='.(int)$pdo->lastInsertId());