<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';
module_csrf_check();
$pdo = getPDO();
$activity = (int)($_POST['activity'] ?? 0);
$person   = (int)($_POST['person'] ?? 0);
$type     = (string)($_POST['type'] ?? '');
try {
    if ($activity < 1 || $person < 1) throw new RuntimeException('Données invalides.');
    $exists = $pdo->prepare('SELECT 1 FROM ACTIVITE WHERE id_activite=?');
    $exists->execute([$activity]);
    if (!$exists->fetchColumn()) throw new RuntimeException('Activité introuvable.');

    switch ($type) {
        case 'volunteer': // ajout direct ; si le bénévole avait déjà fait une demande, elle est approuvée
            $pdo->prepare("INSERT INTO PARTICIPATION_BENEVOLE(id_benevole,id_activite,date_affectation,statut_participation) VALUES(?,?,CURDATE(),'AFFECTE')
                           ON DUPLICATE KEY UPDATE statut_participation='AFFECTE', date_affectation=CURDATE()")->execute([$person, $activity]);
            module_flash('Bénévole affecté à l\'activité.');
            break;
        case 'approve_volunteer':
            $pdo->prepare("UPDATE PARTICIPATION_BENEVOLE SET statut_participation='AFFECTE', date_affectation=CURDATE() WHERE id_benevole=? AND id_activite=?")->execute([$person, $activity]);
            module_flash('Demande approuvée : le bénévole est affecté.');
            break;
        case 'refuse_volunteer':
            $pdo->prepare("UPDATE PARTICIPATION_BENEVOLE SET statut_participation='REFUSE', presence=NULL WHERE id_benevole=? AND id_activite=?")->execute([$person, $activity]);
            module_flash('Demande refusée.');
            break;
        case 'update_volunteer':
            $role = trim((string)($_POST['role_activite'] ?? ''));
            $presence = trim((string)($_POST['presence'] ?? ''));
            $comment = trim((string)($_POST['commentaire'] ?? ''));
            if (mb_strlen($role) > 100) throw new RuntimeException('Le rôle ne doit pas dépasser 100 caractères.');
            if (mb_strlen($comment) > 1000) throw new RuntimeException('Le commentaire est trop long (1000 caractères maximum).');
            if (!in_array($presence, ['', 'PRESENT', 'ABSENT', 'EXCUSE'], true)) throw new RuntimeException('Présence invalide.');
            $pdo->prepare('UPDATE PARTICIPATION_BENEVOLE SET role_activite=?, presence=?, commentaire=? WHERE id_benevole=? AND id_activite=?')
                ->execute([$role !== '' ? $role : null, $presence !== '' ? $presence : null, $comment !== '' ? $comment : null, $person, $activity]);
            module_flash('Rôle, présence et commentaire enregistrés.');
            break;
        case 'beneficiary':
            $pdo->prepare("INSERT INTO PARTICIPATION_BENEFICIAIRE(id_beneficiaire,id_activite,date_participation,statut_participation) VALUES(?,?,CURDATE(),'INSCRIT')")->execute([$person, $activity]);
            module_flash('Bénéficiaire ajouté.');
            break;
        case 'remove_volunteer':
            $pdo->prepare('DELETE FROM PARTICIPATION_BENEVOLE WHERE id_benevole=? AND id_activite=?')->execute([$person, $activity]);
            module_flash('Bénévole retiré de l\'activité.');
            break;
        case 'remove_beneficiary':
            $pdo->prepare('DELETE FROM PARTICIPATION_BENEFICIAIRE WHERE id_beneficiaire=? AND id_activite=?')->execute([$person, $activity]);
            module_flash('Bénéficiaire retiré.');
            break;
        default:
            throw new RuntimeException('Action inconnue.');
    }
} catch (RuntimeException $e) {
    module_flash($e->getMessage());
} catch (Throwable $e) {
    error_log('[PIGO activites/participants] ' . $e->getMessage());
    module_flash('Impossible : participant déjà associé ou données invalides.');
}
header('Location: voir.php?id=' . $activity);
exit;
