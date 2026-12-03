<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireRole('DONATEUR');
$pdo = getPDO();
$cu  = currentUser();

$st = $pdo->prepare('SELECT id_donateur, type_donateur, adresse, date_inscription, statut FROM DONATEUR WHERE id_utilisateur = ? LIMIT 1');
$st->execute([$cu['id']]);
$donor = $st->fetch(PDO::FETCH_ASSOC);
if (!$donor) { // rôle DONATEUR sans fiche : on la crée (idempotent)
    try { $pdo->prepare('INSERT INTO DONATEUR(id_utilisateur) VALUES(?)')->execute([$cu['id']]); } catch (Throwable $e) { error_log('[PIGO donor] ' . $e->getMessage()); }
    $st->execute([$cu['id']]);
    $donor = $st->fetch(PDO::FETCH_ASSOC);
}
if (!$donor) { http_response_code(403); exit('Profil donateur introuvable. Contactez l’administration.'); }
if (($donor['statut'] ?? 'ACTIF') !== 'ACTIF') { http_response_code(403); exit('Votre profil donateur est désactivé. Contactez l’administration.'); }
$donId = (int)$donor['id_donateur'];

const DONOR_TYPE_LABELS   = ['FINANCIER' => 'Financier', 'MATERIEL' => 'Matériel'];
const DONOR_MODE_LABELS   = ['VIREMENT' => 'Virement bancaire', 'MOBILE_MONEY' => 'Mobile money', 'ESPECES' => 'Espèces', 'CHEQUE' => 'Chèque', 'AUTRE' => 'Autre'];

function d_money($n): string { return number_format((float)$n, 0, ',', ' ') . ' FDJ'; }
function d_money2($n): string { return number_format((float)$n, 2, ',', ' ') . ' FDJ'; }
function d_date(?string $s, string $fmt = 'd/m/Y'): string { return $s ? date($fmt, strtotime($s)) : '—'; }
function d_status_label(string $s): string {
    return ['ENREGISTRE' => 'Enregistré', 'VALIDE' => 'Validé', 'ANNULE' => 'Annulé', 'EN_ATTENTE' => 'En attente', 'REFUSE' => 'Refusé', 'CONFIRME' => 'Confirmé'][$s] ?? $s;
}
function d_badge(string $s, ?string $label = null): string {
    $class = ['ENREGISTRE' => 'wait', 'EN_ATTENTE' => 'wait', 'VALIDE' => 'good', 'CONFIRME' => 'good', 'ANNULE' => 'bad', 'REFUSE' => 'bad'][$s] ?? 'muted';
    return '<span class="v-badge ' . $class . '">' . e($label ?? d_status_label($s)) . '</span>';
}
function d_flash(string $message, string $type = 'success'): void { $_SESSION['don_flash'] = ['message' => $message, 'type' => $type]; }
function d_show_flash(): void {
    if (isset($_SESSION['don_flash'])) { $f = $_SESSION['don_flash']; echo '<div class="v-alert v-alert-' . e($f['type']) . '">' . e($f['message']) . '</div>'; unset($_SESSION['don_flash']); }
}
function d_csrf(): void { if (!verifyCsrf($_POST['csrf_token'] ?? null)) { http_response_code(419); exit('Jeton de sécurité invalide. Rechargez la page.'); } }
function d_header(string $title, string $active, string $subtitle = ''): void {
    global $pageTitle, $activeMenu; $pageTitle = $title; $activeMenu = $active;
    require __DIR__ . '/../includes/layout_start.php';
    $v = static fn(string $f): string => (string)@filemtime(__DIR__ . '/../assets/css/' . $f);
    echo '<link rel="stylesheet" href="' . e(BASE_URL) . '/assets/css/volunteer.css?v=' . $v('volunteer.css') . '"><link rel="stylesheet" href="' . e(BASE_URL) . '/assets/css/donor.css?v=' . $v('donor.css') . '">';
    echo '<main class="v-page"><header class="v-heading"><div><span class="v-eyebrow">ESPACE DONATEUR</span><h1>' . e($title) . '</h1><p>' . e($subtitle) . '</p></div></header>';
    d_show_flash();
}
function d_footer(): void { echo '</main>'; require __DIR__ . '/../includes/layout_end.php'; }
