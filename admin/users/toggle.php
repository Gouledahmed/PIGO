<?php
declare(strict_types=1);
require_once __DIR__.'/../../core/auth.php';
requireRole('ADMINISTRATEUR');
if($_SERVER['REQUEST_METHOD']!=='POST'||!verifyCsrf($_POST['csrf_token']??null)){http_response_code(400);exit('Requête invalide.');}
$id=(int)($_POST['id']??0);
if($id<1||$id===(int)currentUser()['id']){http_response_code(403);exit('Action non autorisée.');}
$pdo=getPDO();$st=$pdo->prepare("SELECT statut FROM UTILISATEUR WHERE id_utilisateur=?");$st->execute([$id]);$status=$st->fetchColumn();
if($status===false){http_response_code(404);exit('Utilisateur introuvable.');}
if(($_SESSION['active_role']??null)!=='ADMINISTRATEUR'){$adm=$pdo->prepare("SELECT COUNT(*) FROM POSSEDER p JOIN `ROLE` r ON r.id_role=p.id_role WHERE p.id_utilisateur=? AND r.nom_role='ADMINISTRATEUR'");$adm->execute([$id]);if((int)$adm->fetchColumn()>0){http_response_code(403);exit('Action non autorisée.');}}
$new=$status==='ACTIF'?'INACTIF':'ACTIF';$pdo->prepare("UPDATE UTILISATEUR SET statut=? WHERE id_utilisateur=?")->execute([$new,$id]);
redirect('/admin/users/index.php?changed=1');
