<?php
require_once __DIR__.'/../common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/volunteer/activites/affectations.php'); }
v_csrf();
$aid = (int)($_POST['id_activite'] ?? 0);
$st = $pdo->prepare('SELECT p.statut_participation, p.presence, a.statut FROM PARTICIPATION_BENEVOLE p JOIN ACTIVITE a ON a.id_activite=p.id_activite WHERE p.id_benevole=? AND p.id_activite=?');
$st->execute([$volId, $aid]);
$row = $st->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    v_flash('Participation introuvable.', 'error');
} elseif ($row['presence'] !== null && $row['presence'] !== '') {
    v_flash('Votre présence est déjà enregistrée : annulation impossible.', 'error');
} elseif ($row['statut_participation'] === 'AFFECTE' && $row['statut'] !== 'PLANIFIEE') {
    v_flash('L\'activité a déjà commencé : contactez l\'administration pour vous désister.', 'error');
} else {
    $pdo->prepare('DELETE FROM PARTICIPATION_BENEVOLE WHERE id_benevole=? AND id_activite=?')->execute([$volId, $aid]);
    v_flash($row['statut_participation'] === 'DEMANDE' ? 'Votre demande a été annulée.' : 'Votre participation a été annulée.');
}
redirect('/volunteer/activites/affectations.php');
