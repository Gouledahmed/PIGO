<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireRole('BENEVOLE');
$pdo = getPDO();
$cu = currentUser();
$stmt = $pdo->prepare('SELECT id_benevole, competences, disponibilites, date_inscription, statut FROM BENEVOLE WHERE id_utilisateur=? LIMIT 1');
$stmt->execute([$cu['id']]);
$vol = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$vol) { http_response_code(403); exit('Profil bénévole introuvable. Contactez l’administration.'); }
if (($vol['statut'] ?? 'ACTIF') !== 'ACTIF') { http_response_code(403); exit('Votre profil bénévole est désactivé. Contactez l’administration.'); }
$volId = (int)$vol['id_benevole'];
function v_flash(string $message, string $type='success'): void { $_SESSION['vol_flash']=['message'=>$message,'type'=>$type]; }
function v_show_flash(): void { if(isset($_SESSION['vol_flash'])) { $f=$_SESSION['vol_flash']; echo '<div class="v-alert v-alert-'.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['vol_flash']); } }
function v_header(string $title,string $active,string $subtitle=''): void { global $pageTitle,$activeMenu; $pageTitle=$title; $activeMenu=preg_replace('/^volunteer\./','',$active); require __DIR__.'/../includes/layout_start.php'; echo '<link rel="stylesheet" href="'.e(BASE_URL).'/assets/css/volunteer.css"><main class="v-page"><header class="v-heading"><div><span class="v-eyebrow">ESPACE BÉNÉVOLE</span><h1>'.e($title).'</h1><p>'.e($subtitle).'</p></div></header>'; v_show_flash(); }
function v_footer(): void { echo '</main>'; require __DIR__.'/../includes/layout_end.php'; }
function v_csrf(): void { if(!verifyCsrf($_POST['csrf_token']??null)){http_response_code(419);exit('Jeton de sécurité invalide. Rechargez la page.');} }
function v_status_label(string $s): string { return ['PLANIFIEE'=>'Planifiée','EN_COURS'=>'En cours','TERMINEE'=>'Terminée','ANNULEE'=>'Annulée','AFFECTE'=>'Affecté','DEMANDE'=>'Demande envoyée','INSCRIT'=>'Inscrit','CONFIRME'=>'Confirmé','REFUSE'=>'Refusé','PRESENT'=>'Présent','ABSENT'=>'Absent','EXCUSE'=>'Excusé'][$s]??$s; }
function v_badge(string $s): string { $class=['AFFECTE'=>'good','DEMANDE'=>'wait','INSCRIT'=>'good','CONFIRME'=>'good','REFUSE'=>'bad','PRESENT'=>'good','ABSENT'=>'bad','EXCUSE'=>'wait','TERMINEE'=>'muted','EN_COURS'=>'info','PLANIFIEE'=>'wait'][$s]??'muted';return '<span class="v-badge '.$class.'">'.e(v_status_label($s)).'</span>'; }
