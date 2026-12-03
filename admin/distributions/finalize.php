<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if($_SERVER['REQUEST_METHOD']!=='POST')exit('Requête invalide'); module_csrf_check();
$pdo=getPDO();$id=(int)($_POST['id']??0);$user=currentUser();$uid=(int)($user['id']??$user['id_utilisateur']??0);
try{$pdo->beginTransaction();
$d=$pdo->prepare("SELECT statut FROM DISTRIBUTION WHERE id_distribution=? FOR UPDATE");$d->execute([$id]);if($d->fetchColumn()!=='PLANIFIEE')throw new RuntimeException('Distribution déjà traitée.');
$items=$pdo->prepare("SELECT dd.id_ressource,dd.quantite,r.quantite_stock FROM DETAIL_DISTRIBUTION dd JOIN RESSOURCE r ON r.id_ressource=dd.id_ressource WHERE dd.id_distribution=? FOR UPDATE");$items->execute([$id]);$items=$items->fetchAll();
if(!$items)throw new RuntimeException('Aucune ressource prévue.');
foreach($items as $it){if((float)$it['quantite_stock']<(float)$it['quantite'])throw new RuntimeException('Stock insuffisant pour la ressource ID '.$it['id_ressource']);}
foreach($items as $it){
    $pdo->prepare('UPDATE RESSOURCE SET quantite_stock=quantite_stock-? WHERE id_ressource=?')
        ->execute([$it['quantite'],$it['id_ressource']]);

    // SQL paramétré : 4 paramètres correspondent aux 4 valeurs variables.
    $commentaire = 'Sortie lors de la finalisation de la distribution #' . $id;
    $stmtMouvement = $pdo->prepare(
        "INSERT INTO MOUVEMENT_STOCK
        (type_mouvement, quantite, motif, commentaire, id_ressource, id_utilisateur, id_distribution)
        VALUES ('SORTIE', ?, 'Distribution ONG', ?, ?, ?, ?)"
    );
    $stmtMouvement->execute([
        $it['quantite'],
        $commentaire,
        $it['id_ressource'],
        $uid,
        $id
    ]);
}
$pdo->prepare("UPDATE BENEFICIAIRE_DISTRIBUTION SET statut_reception='RECU',date_reception=NOW() WHERE id_distribution=?")->execute([$id]);
$pdo->prepare("UPDATE DISTRIBUTION SET statut='TERMINEE' WHERE id_distribution=?")->execute([$id]);$pdo->commit();
header('Location: voir.php?id='.$id);exit;
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();http_response_code(400);exit('Finalisation annulée : '.e($e->getMessage()));}
