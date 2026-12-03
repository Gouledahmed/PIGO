<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';

function r_post_check(): void { module_csrf_check(); }
function r_redirect(string $url): never { header('Location: '.$url); exit; }
function r_user_id(): int { return (int)($_SESSION['user_id'] ?? 0); }

function r_stock_move(PDO $pdo, int $id, string $type, float $qty, string $motif, string $commentaire=''): void {
    if (!in_array($type, ['ENTREE','SORTIE'], true)) throw new RuntimeException('Type de mouvement invalide.');
    if ($qty <= 0) throw new RuntimeException('La quantité doit être strictement positive.');
    $uid=r_user_id();
    if ($uid<=0) throw new RuntimeException('Utilisateur connecté introuvable dans la session.');

    $pdo->beginTransaction();
    try {
        $s=$pdo->prepare('SELECT quantite_stock FROM RESSOURCE WHERE id_ressource=? AND actif=1 FOR UPDATE');
        $s->execute([$id]); $stock=$s->fetchColumn();
        if ($stock===false) throw new RuntimeException('Ressource introuvable ou inactive.');
        $before=(float)$stock;
        if ($type==='SORTIE' && $qty>$before) throw new RuntimeException('Stock insuffisant. Disponible : '.number_format($before,3,',',' '));
        $after=($type==='ENTREE')?$before+$qty:$before-$qty;
        $pdo->prepare('UPDATE RESSOURCE SET quantite_stock=? WHERE id_ressource=?')->execute([$after,$id]);
        $sql='INSERT INTO MOUVEMENT_STOCK(type_mouvement,quantite,motif,commentaire,id_ressource,id_utilisateur) VALUES(?,?,?,?,?,?)';
        $pdo->prepare($sql)->execute([$type,$qty,$motif?:null,$commentaire?:null,$id,$uid]);
        $pdo->commit();
    } catch(Throwable $e) {
        if($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
function r_token(): string { return e($_SESSION['csrf_token']??''); }
function r_form_token(): string { return csrfField(); }
function r_number($n): string { return number_format((float)$n,3,',',' '); }
