<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Méthode non autorisée'); }
module_csrf_check();
$id = (int)($_POST['id_don'] ?? 0);
$action = (string)($_POST['action'] ?? '');
$map = ['valider' => 'VALIDE', 'annuler' => 'ANNULE'];
if ($id <= 0 || !isset($map[$action])) { http_response_code(400); exit('Requête invalide'); }
$st = $pdo->prepare('UPDATE DON SET statut=? WHERE id_don=? AND statut=\'ENREGISTRE\'');
$st->execute([$map[$action], $id]);
module_flash($st->rowCount() ? ($action === 'valider' ? 'Don #' . $id . ' validé. Vous pouvez maintenant émettre le reçu.' : 'Don #' . $id . ' annulé.') : 'Ce don ne peut plus être modifié (déjà traité).');
redirect('/admin/dons/voir.php?id=' . $id);
