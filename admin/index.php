<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/auth.php';
requireRole('ADMINISTRATEUR');

$pageTitle = 'Tableau de bord général';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../includes/layout_start.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
?>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin-dashboard.css">
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin-dashboard-charts.css">
<?php
function dashboardCount(PDO $pdo, string $sql): int {
    try { return (int) $pdo->query($sql)->fetchColumn(); }
    catch (Throwable $e) { return 0; }
}
function dashboardValue(PDO $pdo, string $sql): float {
    try { return (float) ($pdo->query($sql)->fetchColumn() ?? 0); }
    catch (Throwable $e) { return 0.0; }
}
function dashboardRows(PDO $pdo, string $sql): array {
    try { return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC); }
    catch (Throwable $e) { return []; }
}

$beneficiaires = dashboardCount($pdo, "SELECT COUNT(*) FROM BENEFICIAIRE");
$benevoles = dashboardCount($pdo, "SELECT COUNT(*) FROM BENEVOLE");
$donateurs = dashboardCount($pdo, "SELECT COUNT(*) FROM DONATEUR");
$projets = dashboardCount($pdo, "SELECT COUNT(*) FROM PROJET");
$projetsActifs = dashboardCount($pdo, "SELECT COUNT(*) FROM PROJET WHERE statut IN ('EN_COURS','EN COURS','ACTIF')");
$montantDons = dashboardValue($pdo, "SELECT COALESCE(SUM(montant),0) FROM DON WHERE montant IS NOT NULL");
$ressources = dashboardCount($pdo, "SELECT COUNT(*) FROM RESSOURCE WHERE statut='ACTIVE'");
$stocksFaibles = dashboardCount($pdo, "SELECT COUNT(*) FROM RESSOURCE WHERE statut='ACTIVE' AND quantite_stock <= seuil_alerte");
$demandesAttente = dashboardCount($pdo, "SELECT COUNT(*) FROM DEMANDE_AIDE WHERE statut='EN_ATTENTE'");
$distributionsAVenir = dashboardCount($pdo, "SELECT COUNT(*) FROM DISTRIBUTION WHERE date_distribution >= NOW() AND statut IN ('PLANIFIEE','PLANIFIE')");

$recentActivities = dashboardRows($pdo, "SELECT a.nom_activite, a.date_debut, a.statut, p.nom_projet
    FROM ACTIVITE a JOIN PROJET p ON p.id_projet=a.id_projet
    ORDER BY COALESCE(a.date_debut,'1900-01-01') DESC, a.id_activite DESC LIMIT 5");
$lowStockRows = dashboardRows($pdo, "SELECT nom, quantite_stock, seuil_alerte, unite
    FROM RESSOURCE WHERE statut='ACTIVE' AND quantite_stock <= seuil_alerte
    ORDER BY quantite_stock ASC LIMIT 5");
$monthRows = dashboardRows($pdo, "SELECT DATE_FORMAT(date_don,'%Y-%m') AS mois, COALESCE(SUM(montant),0) AS total
    FROM DON WHERE date_don >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) AND montant IS NOT NULL
    GROUP BY DATE_FORMAT(date_don,'%Y-%m') ORDER BY mois ASC");
$monthMap = [];
foreach ($monthRows as $row) { $monthMap[$row['mois']] = (float)$row['total']; }
$chartMonths = [];
for ($i=5; $i>=0; $i--) { $key = date('Y-m', strtotime("-{$i} months")); $chartMonths[]=['key'=>$key,'label'=>date('M Y',strtotime($key.'-01')),'value'=>$monthMap[$key] ?? 0]; }
$chartMax = max(array_column($chartMonths,'value')) ?: 1;

// Données des graphiques de répartition — les requêtes tolèrent les tables/colonnes absentes.
$benefByStatus = dashboardRows($pdo, "SELECT COALESCE(statut,'NON_RENSEIGNE') AS label, COUNT(*) AS total FROM BENEFICIAIRE GROUP BY statut ORDER BY total DESC");
$volByStatus = dashboardRows($pdo, "SELECT COALESCE(statut,'NON_RENSEIGNE') AS label, COUNT(*) AS total FROM BENEVOLE GROUP BY statut ORDER BY total DESC");
$projectByStatus = dashboardRows($pdo, "SELECT COALESCE(statut,'NON_RENSEIGNE') AS label, COUNT(*) AS total FROM PROJET GROUP BY statut ORDER BY total DESC");
$activityByStatus = dashboardRows($pdo, "SELECT COALESCE(statut,'NON_RENSEIGNE') AS label, COUNT(*) AS total FROM ACTIVITE GROUP BY statut ORDER BY total DESC");
$distributionByStatus = dashboardRows($pdo, "SELECT COALESCE(statut,'NON_RENSEIGNE') AS label, COUNT(*) AS total FROM DISTRIBUTION GROUP BY statut ORDER BY total DESC");
$resourceRows = dashboardRows($pdo, "SELECT nom, quantite_stock, seuil_alerte, unite FROM RESSOURCE WHERE statut='ACTIVE' ORDER BY quantite_stock ASC LIMIT 6");

$renderStatusChart = static function(string $title, string $icon, array $rows): void {
    $total = array_sum(array_map(static fn($r) => (int)($r['total'] ?? 0), $rows));
    echo '<article class="dash-panel dash-visual-panel"><div class="panel-head"><div><h2>'.e($icon).' '.e($title).'</h2><p>'.number_format($total,0,',',' ').' élément(s)</p></div></div>';
    if (!$rows) { echo '<div class="empty-state">Aucune donnée disponible.</div>'; }
    else {
        echo '<div class="status-chart">';
        $palette = ['#0a9a7a','#0ea5e9','#f59e0b','#ec4899','#6366f1','#14b8a6','#ef4444'];
        foreach ($rows as $i=>$r) {
            $n=(int)($r['total'] ?? 0); $pct=$total>0 ? round($n/$total*100) : 0;
            $color=$palette[$i%count($palette)];
            echo '<div class="status-chart-row"><div class="status-chart-meta"><span>'.e((string)($r['label'] ?? 'Non renseigné')).'</span><strong>'.number_format($n,0,',',' ').' · '.$pct.'%</strong></div>';
            echo '<div class="status-chart-track"><div class="status-chart-fill" style="width:'.$pct.'%;background:'.$color.'"></div></div></div>';
        }
        echo '</div>';
    }
    echo '</article>';
};

// ---- Graphiques SVG (utilisent uniquement les données déjà chargées ci-dessus) ----
$chartColors = ['#0a9a7a','#0ea5e9','#f59e0b','#ec4899','#6366f1','#14b8a6','#ef4444'];
$renderDonut = static function(string $title, string $subtitle, array $items, string $centerLabel) use ($chartColors): void {
    $items = array_values(array_filter($items, static fn($i) => (float)$i['value'] > 0));
    $total = array_sum(array_map(static fn($i) => (float)$i['value'], $items));
    echo '<article class="dash-panel dash-visual-panel"><div class="panel-head"><div><h2>'.e($title).'</h2><p>'.e($subtitle).'</p></div></div>';
    if ($total <= 0) { echo '<div class="empty-state">Aucune donnée disponible.</div></article>'; return; }
    $r = 70; $c = 2 * M_PI * $r; $offset = 0.0;
    echo '<div class="donut-wrap"><svg class="donut" viewBox="0 0 200 200" role="img" aria-label="'.e($title).'"><circle cx="100" cy="100" r="'.$r.'" fill="none" stroke="#e8f1ee" stroke-width="26"/>';
    foreach ($items as $i => $it) {
        $len = ((float)$it['value'] / $total) * $c;
        echo '<circle cx="100" cy="100" r="'.$r.'" fill="none" stroke="'.$chartColors[$i % count($chartColors)].'" stroke-width="26" stroke-dasharray="'.round($len,2).' '.round($c-$len,2).'" stroke-dashoffset="'.round(-$offset,2).'" transform="rotate(-90 100 100)"><title>'.e((string)$it['label']).' : '.number_format((float)$it['value'],0,',',' ').'</title></circle>';
        $offset += $len;
    }
    echo '<text x="100" y="98" text-anchor="middle" class="donut-total">'.number_format($total,0,',',' ').'</text><text x="100" y="118" text-anchor="middle" class="donut-sub">'.e($centerLabel).'</text></svg><ul class="donut-legend">';
    foreach ($items as $i => $it) {
        $pct = round(((float)$it['value'] / $total) * 100);
        echo '<li><i style="background:'.$chartColors[$i % count($chartColors)].'"></i><span>'.e((string)$it['label']).'</span><strong>'.number_format((float)$it['value'],0,',',' ').' · '.$pct.'%</strong></li>';
    }
    echo '</ul></div></article>';
};
$renderBars = static function(string $title, string $subtitle, array $items) use ($chartColors): void {
    $max = max(array_merge([1], array_map(static fn($i) => (float)$i['value'], $items)));
    echo '<article class="dash-panel dash-visual-panel"><div class="panel-head"><div><h2>'.e($title).'</h2><p>'.e($subtitle).'</p></div></div>';
    if (!$items) { echo '<div class="empty-state">Aucune donnée disponible.</div></article>'; return; }
    echo '<div class="vbars" role="img" aria-label="'.e($title).'">';
    foreach ($items as $i => $it) {
        $h = max(4, (int)round(((float)$it['value'] / $max) * 100));
        $col = $chartColors[$i % count($chartColors)];
        echo '<div class="vbar"><span class="vbar-val">'.number_format((float)$it['value'],0,',',' ').'</span><div class="vbar-track"><div class="vbar-fill" style="height:'.$h.'%;background:linear-gradient(180deg,'.$col.',#ffffff55),'.$col.'"></div></div><span class="vbar-label">'.e((string)$it['label']).'</span></div>';
    }
    echo '</div></article>';
};
$renderArea = static function(string $title, string $subtitle, array $months): void {
    $n = count($months); $w = 520; $h = 200; $padX = 20; $padT = 24; $padB = 26;
    $max = max(array_merge([1], array_map(static fn($m) => (float)$m['value'], $months)));
    $pts = [];
    foreach ($months as $i => $m) {
        $x = $padX + ($n > 1 ? $i * (($w - 2*$padX) / ($n - 1)) : 0);
        $y = $padT + (1 - ((float)$m['value'] / $max)) * ($h - $padT - $padB);
        $pts[] = [round($x,1), round($y,1), $m];
    }
    $line = implode(' ', array_map(static fn($p) => $p[0].','.$p[1], $pts));
    $area = $padX.','.($h-$padB).' '.$line.' '.end($pts)[0].','.($h-$padB);
    echo '<article class="dash-panel dash-visual-panel"><div class="panel-head"><div><h2>'.e($title).'</h2><p>'.e($subtitle).'</p></div></div>';
    echo '<svg class="area-chart" viewBox="0 0 '.$w.' '.$h.'" role="img" aria-label="'.e($title).'"><defs><linearGradient id="areaG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0a9a7a" stop-opacity=".45"/><stop offset="1" stop-color="#0a9a7a" stop-opacity=".02"/></linearGradient></defs>';
    for ($g = 0; $g <= 3; $g++) { $gy = $padT + $g * (($h-$padT-$padB)/3); echo '<line x1="'.$padX.'" x2="'.($w-$padX).'" y1="'.round($gy,1).'" y2="'.round($gy,1).'" stroke="#e3eeea" stroke-dasharray="4 4"/>'; }
    echo '<polygon points="'.$area.'" fill="url(#areaG)"/><polyline points="'.$line.'" fill="none" stroke="#0a9a7a" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round"/>';
    foreach ($pts as $p) {
        echo '<circle cx="'.$p[0].'" cy="'.$p[1].'" r="5" fill="#fff" stroke="#0a9a7a" stroke-width="3"><title>'.e($p[2]['label']).' : '.number_format((float)$p[2]['value'],0,',',' ').' DJF</title></circle><text x="'.$p[0].'" y="'.($h-8).'" text-anchor="middle" class="area-label">'.e($p[2]['label']).'</text>';
    }
    echo '</svg></article>';
};
$fmt = static fn($n) => number_format((float)$n, 0, ',', ' ');
$fmtMoney = static fn($n) => number_format((float)$n, 2, ',', ' ') . ' ' . 'DJF';
?>
<div class="admin-dashboard">
  <div class="dash-heading">
    <div><span class="dash-eyebrow">ESPACE ADMINISTRATEUR</span><h1>Tableau de bord général</h1><p>Synthèse de l'activité de l'ONG à partir des données enregistrées dans PIGO.</p></div>
    <a class="dash-home-link" href="<?= e(BASE_URL) ?>/admin/accueil.php">← Retour à l'accueil</a>
  </div>

  <section class="dash-stats" aria-label="Indicateurs principaux">
    <article class="dash-stat"><div class="stat-icon">👥</div><div class="stat-label">Bénéficiaires</div><strong><?= $fmt($beneficiaires) ?></strong><small>Profils enregistrés</small></article>
    <article class="dash-stat"><div class="stat-icon">🤝</div><div class="stat-label">Bénévoles</div><strong><?= $fmt($benevoles) ?></strong><small>Profils enregistrés</small></article>
    <article class="dash-stat"><div class="stat-icon">💝</div><div class="stat-label">Donateurs</div><strong><?= $fmt($donateurs) ?></strong><small>Donateurs enregistrés</small></article>
    <article class="dash-stat"><div class="stat-icon">📁</div><div class="stat-label">Projets</div><strong><?= $fmt($projets) ?></strong><small><?= $fmt($projetsActifs) ?> potentiellement en cours*</small></article>
    <article class="dash-stat dash-stat-money"><div class="stat-icon">💰</div><div class="stat-label">Montants de dons enregistrés</div><strong><?= $fmtMoney($montantDons) ?></strong><small>Somme du champ DON.montant (non assimilée aux paiements confirmés)</small></article>
    <article class="dash-stat"><div class="stat-icon">📦</div><div class="stat-label">Ressources actives</div><strong><?= $fmt($ressources) ?></strong><small><?= $fmt($stocksFaibles) ?> en seuil d'alerte ou dessous</small></article>
  </section>
  <p class="dash-note">* Le comptage des projets « en cours » repose sur les statuts EN_COURS, EN COURS ou ACTIF. Les autres statuts sont comptés dans le total.</p>

  <section class="dash-grid">
    <article class="dash-panel dash-chart-panel"><div class="panel-head"><div><h2>Évolution des montants de dons</h2><p>6 derniers mois · sommes enregistrées dans DON</p></div><span class="panel-badge">Données MySQL</span></div>
      <div class="dash-chart" role="img" aria-label="Graphique des montants de dons sur six mois">
      <?php foreach($chartMonths as $m): $height = max(4, (int)round(($m['value']/$chartMax)*100)); ?>
        <div class="chart-column"><div class="chart-value"><?= $fmt($m['value']) ?></div><div class="chart-bar-wrap"><div class="chart-bar" style="height:<?= $height ?>%"></div></div><div class="chart-label"><?= e($m['label']) ?></div></div>
      <?php endforeach; ?>
      </div>
    </article>
    <article class="dash-panel"><div class="panel-head"><div><h2>Alertes et suivi</h2><p>Éléments nécessitant une attention</p></div></div>
      <div class="alert-list">
        <div class="dash-alert <?= $stocksFaibles ? 'alert-warning':'alert-ok' ?>"><span class="alert-symbol">📦</span><div><strong><?= $fmt($stocksFaibles) ?> ressource(s) en stock faible</strong><small>Stock inférieur ou égal au seuil configuré.</small></div></div>
        <div class="dash-alert <?= $demandesAttente ? 'alert-warning':'alert-ok' ?>"><span class="alert-symbol">❤️</span><div><strong><?= $fmt($demandesAttente) ?> demande(s) d'aide en attente</strong><small>Demandes dont le statut est EN_ATTENTE.</small></div></div>
        <div class="dash-alert alert-info"><span class="alert-symbol">🎁</span><div><strong><?= $fmt($distributionsAVenir) ?> distribution(s) à venir</strong><small>Planifiées avec une date future.</small></div></div>
      </div>
    </article>
    <article class="dash-panel"><div class="panel-head"><div><h2>Activités récentes / prochaines</h2><p>Activités de l'ONG triées par date</p></div></div>
      <?php if(!$recentActivities): ?><div class="empty-state">Aucune activité n'est encore enregistrée.</div><?php else: ?><div class="activity-list">
      <?php foreach($recentActivities as $a): ?><div class="activity-item"><span class="activity-dot"></span><div><strong><?= e($a['nom_activite']) ?></strong><small>Projet : <?= e($a['nom_projet']) ?></small></div><span class="activity-date"><?= $a['date_debut'] ? e(date('d/m/Y',strtotime($a['date_debut']))) : 'Date non définie' ?></span></div><?php endforeach; ?></div><?php endif; ?>
    </article>
    <article class="dash-panel"><div class="panel-head"><div><h2>Ressources à surveiller</h2><p>Les 5 stocks les plus bas parmi les ressources en alerte</p></div></div>
      <?php if(!$lowStockRows): ?><div class="empty-state">Aucune ressource n'est actuellement sous son seuil d'alerte.</div><?php else: ?><div class="stock-list">
      <?php foreach($lowStockRows as $r): ?><div class="stock-item"><div><strong><?= e($r['nom']) ?></strong><small>Seuil : <?= e((string)$r['seuil_alerte']) ?> <?= e($r['unite']) ?></small></div><span class="stock-quantity"><?= e((string)$r['quantite_stock']) ?> <?= e($r['unite']) ?></span></div><?php endforeach; ?></div><?php endif; ?>
    </article>
  </section>
  <section class="dash-visual-grid dash-charts-row" aria-label="Graphiques">
    <?php
    $renderDonut('Communauté PIGO','Répartition bénéficiaires, bénévoles et donateurs',[['label'=>'Bénéficiaires','value'=>$beneficiaires],['label'=>'Bénévoles','value'=>$benevoles],['label'=>'Donateurs','value'=>$donateurs]],'personnes');
    $renderDonut('Projets par statut','Vue circulaire de l\'avancement des projets',array_map(static fn($r)=>['label'=>(string)$r['label'],'value'=>(int)$r['total']],$projectByStatus),'projets');
    $renderArea('Tendance des dons','Montants enregistrés sur les 6 derniers mois',$chartMonths);
    $renderBars('Activités par statut','Histogramme du nombre d\'activités',array_map(static fn($r)=>['label'=>(string)$r['label'],'value'=>(int)$r['total']],$activityByStatus));
    ?>
  </section>
  <section class="dash-visual-grid" aria-label="Répartition statistique">
    <?php $renderStatusChart('Bénéficiaires par statut','👥',$benefByStatus); ?>
    <?php $renderStatusChart('Bénévoles par statut','🤝',$volByStatus); ?>
    <?php $renderStatusChart('Projets par statut','📁',$projectByStatus); ?>
    <?php $renderStatusChart('Activités par statut','📅',$activityByStatus); ?>
    <?php $renderStatusChart('Distributions par statut','🎁',$distributionByStatus); ?>
    <article class="dash-panel dash-visual-panel"><div class="panel-head"><div><h2>📦 Niveau des stocks</h2><p>6 ressources actives les plus basses</p></div></div>
      <?php if (!$resourceRows): ?><div class="empty-state">Aucune ressource disponible.</div><?php else: ?>
      <div class="resource-chart"><?php foreach($resourceRows as $r):
        $qty=(float)$r['quantite_stock']; $threshold=(float)$r['seuil_alerte'];
        $ratio=$threshold>0 ? min(100,round($qty/$threshold*100)) : ($qty>0?100:0);
        $critical=$qty<=$threshold;
      ?><div class="resource-chart-row"><div class="status-chart-meta"><span><?= e((string)$r['nom']) ?></span><strong><?= e((string)$r['quantite_stock']) ?> <?= e((string)$r['unite']) ?></strong></div><div class="status-chart-track"><div class="status-chart-fill <?= $critical?'stock-critical':'stock-normal' ?>" style="width:<?= max(3,$ratio) ?>%"></div></div><small>Seuil : <?= e((string)$r['seuil_alerte']) ?> <?= e((string)$r['unite']) ?></small></div><?php endforeach; ?></div>
      <?php endif; ?>
    </article>
  </section>
  <section class="dash-quicklinks"><h2>Accès rapide</h2><div class="quicklink-grid">
    <a href="<?= e(BASE_URL) ?>/admin/accueil.php">🏠 Accueil PIGO</a>
    <a href="<?= e(BASE_URL) ?>/admin/accueil.php#modules">🧩 Modules</a>
    <a class="quicklink-active" href="<?= e(BASE_URL) ?>/admin/users/index.php">👤 Gestion des utilisateurs</a>
    <a class="quicklink-active" href="<?= e(BASE_URL) ?>/admin/rapports/index.php">📈 Rapports et statistiques</a>
  </div></section>
</div>
<?php require_once __DIR__ . '/../includes/layout_end.php'; ?>
