<?php
require_once __DIR__.'/../common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/volunteer/formations/mes_inscriptions.php'); }
v_csrf();
$fid = (int)($_POST['id_formation'] ?? 0);
$st = $pdo->prepare('SELECT i.presence, f.statut FROM INSCRIPTION_FORMATION i JOIN FORMATION f ON f.id_formation=i.id_formation WHERE i.id_benevole=? AND i.id_formation=?');
$st->execute([$volId, $fid]);
$row = $st->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    v_flash('Inscription introuvable.', 'error');
} elseif ($row['presence'] !== null && $row['presence'] !== '') {
    v_flash('Votre présence est déjà enregistrée : annulation impossible.', 'error');
} elseif ($row['statut'] !== 'PLANIFIEE') {
    v_flash('La formation a déjà commencé : contactez l\'administration pour vous désinscrire.', 'error');
} else {
    $pdo->prepare('DELETE FROM INSCRIPTION_FORMATION WHERE id_benevole=? AND id_formation=?')->execute([$volId, $fid]);
    v_flash('Votre inscription a été annulée.');
}
redirect('/volunteer/formations/mes_inscriptions.php');
