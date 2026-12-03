<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Méthode non autorisée'); }
module_csrf_check();
$id = (int)($_POST['id_paiement'] ?? 0);
$action = (string)($_POST['action'] ?? '');
$map = ['confirmer' => 'VALIDE', 'refuser' => 'REFUSE'];
if ($id <= 0 || !isset($map[$action])) { http_response_code(400); exit('Requête invalide'); }
$q = $pdo->prepare('SELECT id_don FROM PAIEMENT WHERE id_paiement=?'); $q->execute([$id]); $idDon = (int)$q->fetchColumn();
if (!$idDon) { http_response_code(404); exit('Paiement introuvable'); }
$st = $pdo->prepare('UPDATE PAIEMENT SET statut=? WHERE id_paiement=? AND statut=\'EN_ATTENTE\'');
$st->execute([$map[$action], $id]);
module_flash($st->rowCount() ? 'Paiement #' . $id . ($action === 'confirmer' ? ' confirmé.' : ' refusé.') : 'Ce paiement a déjà été traité.');
$back = (string)($_POST['back'] ?? '');
redirect($back === 'list' ? '/admin/paiements/index.php' : '/admin/dons/voir.php?id=' . $idDon);
