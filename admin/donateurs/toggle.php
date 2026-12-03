<?php
declare(strict_types=1);require_once __DIR__.'/../modules_common.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit('Méthode non autorisée.');}
module_csrf_check();$id=(int)($_POST['id']??0);if($id<1){module_flash('Identifiant invalide.');redirect('/admin/donateurs/index.php');}
$s=$pdo->prepare('SELECT statut,id_utilisateur FROM DONATEUR WHERE id_donateur=?');$s->execute([$id]);$r=$s->fetch();if(!$r){module_flash('Profil introuvable.');redirect('/admin/donateurs/index.php');}
$new=$r['statut']==='ACTIF'?'INACTIF':'ACTIF';try{$pdo->beginTransaction();$pdo->prepare('UPDATE DONATEUR SET statut=? WHERE id_donateur=?')->execute([$new,$id]);$pdo->prepare('UPDATE UTILISATEUR SET statut=? WHERE id_utilisateur=?')->execute([$new,(int)$r['id_utilisateur']]);$pdo->commit();module_flash('Statut mis à jour : '.$new.'.');}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();module_flash('Erreur lors de la mise à jour du statut.');}
redirect('/admin/donateurs/index.php');
