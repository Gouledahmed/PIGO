<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';

$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}
module_csrf_check();

$idDistribution = (int)($_POST['id_distribution'] ?? 0);
$idBeneficiaire = (int)($_POST['id_beneficiaire'] ?? 0);
$statut = trim($_POST['statut_reception'] ?? '');
$dateInput = trim($_POST['date_reception'] ?? '');
$commentaire = trim($_POST['commentaire'] ?? '');

$allowed = ['PREVU', 'RECU', 'NON_RECU'];
if ($idDistribution <= 0 || $idBeneficiaire <= 0 || !in_array($statut, $allowed, true)) {
    module_flash('Informations de suivi invalides.');
    header('Location: /PIGO/admin/distributions/index.php'); exit;
}

try {
    // S'assurer que le bénéficiaire appartient à cette distribution.
    $check = $pdo->prepare('SELECT 1 FROM BENEFICIAIRE_DISTRIBUTION WHERE id_distribution=? AND id_beneficiaire=?');
    $check->execute([$idDistribution, $idBeneficiaire]);
    if (!$check->fetchColumn()) {
        module_flash('Bénéficiaire non associé à cette distribution.');
        header('Location: /PIGO/admin/distributions/index.php'); exit;
    }

    if ($statut === 'RECU') {
        if ($dateInput === '') {
            $dateSql = date('Y-m-d H:i:s');
        } else {
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $dateInput);
            $dateErrors = DateTime::getLastErrors();
            if (!$dt || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
                module_flash('Date de réception invalide.');
                header('Location: /PIGO/admin/distributions/voir.php?id=' . $idDistribution); exit;
            }
            $dateSql = $dt->format('Y-m-d H:i:s');
        }
    } else {
        $dateSql = null;
    }

    $update = $pdo->prepare('UPDATE BENEFICIAIRE_DISTRIBUTION SET statut_reception=?, date_reception=?, commentaire=? WHERE id_distribution=? AND id_beneficiaire=?');
    $update->execute([$statut, $dateSql, ($commentaire !== '' ? $commentaire : null), $idDistribution, $idBeneficiaire]);

    module_flash('Suivi de réception mis à jour.');
} catch (Throwable $e) {
    module_flash('Erreur lors de la mise à jour du suivi de réception : ' . $e->getMessage());
}
header('Location: /PIGO/admin/distributions/voir.php?id=' . $idDistribution); exit;
