<?php
declare(strict_types=1);
require_once __DIR__ . '/../modules_common.php';

$pdo = getPDO();
$start = $_GET['debut'] ?? '';
$end = $_GET['fin'] ?? '';
$validDate = static function($v): bool {
    if (!$v) return true;
    $d = DateTime::createFromFormat('Y-m-d', (string)$v);
    return $d && $d->format('Y-m-d') === $v;
};
if (!$validDate($start) || !$validDate($end) || ($start && $end && $start > $end)) {
    $start = $end = '';
}
$params = [];
$dateDon = '';
$dateDist = '';
$dateProjet = '';
$dateBenef = '';
if ($start) {
    $dateDon .= ' AND DATE(d.date_don) >= :debut';
    $dateDist .= ' AND DATE(x.date_distribution) >= :debut';
    $dateProjet .= ' AND (p.date_debut IS NULL OR p.date_debut >= :debut)';
    $dateBenef .= ' AND b.date_inscription >= :debut';
    $params[':debut'] = $start;
}
if ($end) {
    $dateDon .= ' AND DATE(d.date_don) <= :fin';
    $dateDist .= ' AND DATE(x.date_distribution) <= :fin';
    $dateProjet .= ' AND (p.date_debut IS NULL OR p.date_debut <= :fin)';
    $dateBenef .= ' AND b.date_inscription <= :fin';
    $params[':fin'] = $end;
}

function reportQuery(PDO $pdo, string $sql, array $params = []): array {
    // Emulated prepares allow a named placeholder to occur more than once
    // (the project date filter uses :debut / :fin twice).
    $stmt = $pdo->prepare($sql, [PDO::ATTR_EMULATE_PREPARES => true]);

    // PDO execute() is safest with parameter names without the leading colon.
    $normalized = [];
    foreach ($params as $key => $value) {
        $normalized[ltrim((string)$key, ':')] = $value;
    }

    $stmt->execute($normalized);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function reportScalar(PDO $pdo, string $sql, array $params = []): float|int {
    $stmt = $pdo->prepare($sql, [PDO::ATTR_EMULATE_PREPARES => true]);

    $normalized = [];
    foreach ($params as $key => $value) {
        $normalized[ltrim((string)$key, ':')] = $value;
    }

    $stmt->execute($normalized);
    $value = $stmt->fetchColumn();

    if ($value === false || $value === null || $value === '') {
        return 0;
    }
    // PDO/MySQL often returns numeric aggregates as strings.
    return is_numeric($value) ? (0 + $value) : 0;
}

$benefCount = reportScalar($pdo, "SELECT COUNT(*) FROM BENEFICIAIRE b WHERE 1=1 $dateBenef", $params);
$volunteerCount = reportScalar($pdo, "SELECT COUNT(*) FROM BENEVOLE", []);
$volunteerRows = reportQuery($pdo, "SELECT statut, COUNT(*) nb FROM BENEVOLE GROUP BY statut ORDER BY statut", []);
$donCount = reportScalar($pdo, "SELECT COUNT(*) FROM DON d WHERE 1=1 $dateDon", $params);
$donAmount = reportScalar($pdo, "SELECT COALESCE(SUM(CASE WHEN d.montant IS NOT NULL THEN d.montant ELSE (SELECT COALESCE(SUM(pa.montant),0) FROM PAIEMENT pa WHERE pa.id_don=d.id_don AND pa.statut IN ('PAYE','VALIDE','EFFECTUE','CONFIRME')) END),0) FROM DON d WHERE 1=1 $dateDon", $params);
$projectCount = reportScalar($pdo, "SELECT COUNT(*) FROM PROJET p WHERE 1=1 $dateProjet", $params);
$projectActive = reportScalar($pdo, "SELECT COUNT(*) FROM PROJET p WHERE p.statut IN ('EN_COURS','EN COURS','ACTIF','ACTIVE') $dateProjet", $params);
$distributionCount = reportScalar($pdo, "SELECT COUNT(*) FROM DISTRIBUTION x WHERE 1=1 $dateDist", $params);
$distributionCompleted = reportScalar($pdo, "SELECT COUNT(*) FROM DISTRIBUTION x WHERE x.statut IN ('TERMINEE','TERMINÉE','REALISEE','RÉALISÉE','EFFECTUEE','EFFECTUÉE') $dateDist", $params);
$beneficiaryDistributionCount = reportScalar($pdo, "SELECT COUNT(DISTINCT bd.id_beneficiaire) FROM BENEFICIAIRE_DISTRIBUTION bd JOIN DISTRIBUTION x ON x.id_distribution=bd.id_distribution WHERE 1=1 $dateDist", $params);

$donByMonth = reportQuery($pdo, "SELECT DATE_FORMAT(d.date_don,'%Y-%m') mois, COUNT(*) nb_dons, COALESCE(SUM(d.montant),0) montant FROM DON d WHERE 1=1 $dateDon GROUP BY DATE_FORMAT(d.date_don,'%Y-%m') ORDER BY mois DESC LIMIT 12", $params);
$donTypes = reportQuery($pdo, "SELECT d.type_don, COUNT(*) nb, COALESCE(SUM(d.montant),0) montant FROM DON d WHERE 1=1 $dateDon GROUP BY d.type_don ORDER BY nb DESC", $params);
$projectRows = reportQuery($pdo, "SELECT p.nom_projet,p.statut,p.date_debut,p.date_fin,p.budget_previsionnel,p.taux_avancement FROM PROJET p WHERE 1=1 $dateProjet ORDER BY p.date_debut DESC", $params);
$distRows = reportQuery($pdo, "SELECT x.id_distribution,x.date_distribution,x.lieu,x.statut,COUNT(DISTINCT bd.id_beneficiaire) nb_benef,COALESCE(SUM(dd.quantite),0) quantite_planifiee FROM DISTRIBUTION x LEFT JOIN BENEFICIAIRE_DISTRIBUTION bd ON bd.id_distribution=x.id_distribution LEFT JOIN DETAIL_DISTRIBUTION dd ON dd.id_distribution=x.id_distribution WHERE 1=1 $dateDist GROUP BY x.id_distribution,x.date_distribution,x.lieu,x.statut ORDER BY x.date_distribution DESC", $params);
$benefRows = reportQuery($pdo, "SELECT b.statut,COUNT(*) nb FROM BENEFICIAIRE b WHERE 1=1 $dateBenef GROUP BY b.statut", $params);
$export = $_GET['export'] ?? '';
if ($export === 'csv') {
    $reportData = [
      ['Rapport global PIGO', ''],
      ['Période début', $start], ['Période fin', $end],
      ['Bénéficiaires enregistrés', $benefCount],
      ['Bénévoles enregistrés', $volunteerCount],
      ['Dons enregistrés', $donCount],
      ['Montant des dons (montant déclaré ou paiements validés)', $donAmount],
      ['Projets', $projectCount], ['Projets actifs', $projectActive],
      ['Distributions', $distributionCount], ['Distributions terminées', $distributionCompleted],
      ['Bénéficiaires impliqués dans des distributions', $beneficiaryDistributionCount],
      [], ['Bénévoles par statut', 'Nombre'],
    ];
    foreach ($volunteerRows as $r) $reportData[] = [$r['statut'], $r['nb']];
    $reportData[] = [];
    $reportData[] = ['Dons par type', 'Nombre', 'Montant'];
    foreach ($donTypes as $r) $reportData[] = [$r['type_don'], $r['nb'], $r['montant']];
    $reportData[] = [];
    $reportData[] = ['Projets', 'Statut', 'Début', 'Fin', 'Budget', 'Avancement'];
    foreach ($projectRows as $r) $reportData[] = [$r['nom_projet'],$r['statut'],$r['date_debut'],$r['date_fin'],$r['budget_previsionnel'],$r['taux_avancement']];
    $reportData[] = [];
    $reportData[] = ['Distributions', 'Date', 'Lieu', 'Statut', 'Bénéficiaires', 'Quantité planifiée'];
    foreach ($distRows as $r) $reportData[] = [$r['id_distribution'],$r['date_distribution'],$r['lieu'],$r['statut'],$r['nb_benef'],$r['quantite_planifiee']];
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rapport_pigo.csv"');
    $out = fopen('php://output','w');
    fwrite($out, "\xEF\xBB\xBF");
    foreach ($reportData as $row) fputcsv($out, $row, ';');
    fclose($out); exit;
}
module_header('Rapports et statistiques', 'reports', 'Vue d’ensemble des indicateurs et rapports de l’ONG.');
?>
<style>
.report-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin:20px 0}
.report-card{padding:18px;border:1px solid #e1e7ef;border-radius:12px;background:#fff}
.report-card .label{color:#64748b;font-size:13px}.report-card .value{font-size:28px;font-weight:700;margin-top:8px;color:#153b65}
.report-section{background:#fff;border:1px solid #e1e7ef;border-radius:12px;padding:18px;margin:18px 0}
.report-table{width:100%;border-collapse:collapse}.report-table th,.report-table td{padding:9px;border-bottom:1px solid #e5e7eb;text-align:left}
.report-actions{display:flex;gap:10px;flex-wrap:wrap;margin:12px 0}
@media print{.no-print,nav,header{display:none!important}.report-section,.report-card{break-inside:avoid;border:1px solid #bbb}.report-grid{grid-template-columns:repeat(3,1fr)}body{background:white}}
</style>
<div class="report-section no-print">
<form method="get" class="report-actions" style="align-items:end">
<label>Du <input type="date" name="debut" value="<?= e($start) ?>"></label>
<label>Au <input type="date" name="fin" value="<?= e($end) ?>"></label>
<button type="submit">Filtrer</button>
<a href="index.php">Réinitialiser</a>
<a href="?debut=<?= urlencode($start) ?>&fin=<?= urlencode($end) ?>&export=csv">Exporter CSV / Excel</a>
<button type="button" onclick="window.print()">Imprimer / PDF</button>
</form>
<p><small>Les filtres de dates sont appliqués selon la date de don, d’inscription, de début de projet ou de distribution. Le PDF peut être généré via « Imprimer » → « Enregistrer au format PDF ».</small></p>
</div>
<div class="report-grid">
<div class="report-card"><div class="label">Bénéficiaires enregistrés</div><div class="value"><?= number_format((int)$benefCount,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Bénévoles enregistrés</div><div class="value"><?= number_format((int)$volunteerCount,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Dons enregistrés</div><div class="value"><?= number_format((int)$donCount,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Montant des dons</div><div class="value"><?= number_format((float)$donAmount,2,',',' ') ?></div></div>
<div class="report-card"><div class="label">Projets</div><div class="value"><?= number_format((int)$projectCount,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Projets actifs</div><div class="value"><?= number_format((int)$projectActive,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Distributions</div><div class="value"><?= number_format((int)$distributionCount,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Distributions terminées</div><div class="value"><?= number_format((int)$distributionCompleted,0,',',' ') ?></div></div>
<div class="report-card"><div class="label">Bénéficiaires dans les distributions</div><div class="value"><?= number_format((int)$beneficiaryDistributionCount,0,',',' ') ?></div></div>
</div>

<div class="report-section"><h2>👥 Bénéficiaires — par statut</h2>
<table class="report-table"><thead><tr><th>Statut</th><th>Nombre</th></tr></thead><tbody>
<?php foreach ($benefRows as $r): ?><tr><td><?= e($r['statut']) ?></td><td><?= e((string)$r['nb']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="report-section"><h2>🙋 Bénévoles — par statut</h2>
<table class="report-table"><thead><tr><th>Statut</th><th>Nombre</th></tr></thead><tbody>
<?php foreach ($volunteerRows as $r): ?><tr><td><?= e((string)($r['statut'] ?? 'Non renseigné')) ?></td><td><?= e((string)$r['nb']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="report-section"><h2>💰 Dons — par type</h2>
<table class="report-table"><thead><tr><th>Type</th><th>Nombre</th><th>Montant déclaré</th></tr></thead><tbody>
<?php foreach ($donTypes as $r): ?><tr><td><?= e($r['type_don']) ?></td><td><?= e((string)$r['nb']) ?></td><td><?= number_format((float)$r['montant'],2,',',' ') ?></td></tr><?php endforeach; ?>
</tbody></table>
<h3>Historique mensuel (12 derniers mois)</h3><table class="report-table"><thead><tr><th>Mois</th><th>Nombre de dons</th><th>Montant</th></tr></thead><tbody>
<?php foreach ($donByMonth as $r): ?><tr><td><?= e($r['mois']) ?></td><td><?= e((string)$r['nb_dons']) ?></td><td><?= number_format((float)$r['montant'],2,',',' ') ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="report-section"><h2>📌 Projets</h2>
<table class="report-table"><thead><tr><th>Projet</th><th>Statut</th><th>Début</th><th>Fin</th><th>Budget prévu</th><th>Avancement</th></tr></thead><tbody>
<?php foreach ($projectRows as $r): ?><tr><td><?= e($r['nom_projet']) ?></td><td><?= e($r['statut']) ?></td><td><?= e($r['date_debut']) ?></td><td><?= e($r['date_fin']) ?></td><td><?= $r['budget_previsionnel']===null?'—':number_format((float)$r['budget_previsionnel'],2,',',' ') ?></td><td><?= e((string)$r['taux_avancement']) ?>%</td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="report-section"><h2>🎁 Distributions</h2>
<table class="report-table"><thead><tr><th>#</th><th>Date</th><th>Lieu</th><th>Statut</th><th>Bénéficiaires</th><th>Quantité planifiée</th></tr></thead><tbody>
<?php foreach ($distRows as $r): ?><tr><td><?= e((string)$r['id_distribution']) ?></td><td><?= e($r['date_distribution']) ?></td><td><?= e($r['lieu']) ?></td><td><?= e($r['statut']) ?></td><td><?= e((string)$r['nb_benef']) ?></td><td><?= e((string)$r['quantite_planifiee']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php module_footer(); ?>
