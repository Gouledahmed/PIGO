<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireRole('BENEFICIAIRE');
$pdo = getPDO();
$cu = currentUser();
$benefStmt = $pdo->prepare('SELECT id_beneficiaire, date_naissance, sexe, adresse, situation_sociale, date_inscription, statut FROM BENEFICIAIRE WHERE id_utilisateur=? LIMIT 1');
$benefStmt->execute([$cu['id']]);
$benef = $benefStmt->fetch(PDO::FETCH_ASSOC);
if (!$benef) { http_response_code(403); exit('Profil bénéficiaire introuvable. Contactez l’administration.'); }
$benefId = (int)$benef['id_beneficiaire'];
function b_e(?string $v): string { return e($v); }
function b_flash(string $message, string $type='success'): void { $_SESSION['benef_flash']=['message'=>$message,'type'=>$type]; }
function b_show_flash(): void { if(isset($_SESSION['benef_flash'])) { $f=$_SESSION['benef_flash']; echo '<div class="b-alert b-alert-'.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['benef_flash']); } }
function b_header(string $title,string $active,string $subtitle=''): void {
 global $pageTitle,$activeMenu; $pageTitle=$title; $activeMenu=$active;
 require __DIR__.'/../includes/layout_start.php';
 echo '<link rel="stylesheet" href="'.e(BASE_URL).'/assets/css/beneficiary.css"><main class="b-page"><header class="b-heading"><div><span class="b-eyebrow">ESPACE BÉNÉFICIAIRE</span><h1>'.e($title).'</h1><p>'.e($subtitle).'</p></div></header>'; b_show_flash();
}
function b_footer(): void { echo '</main>'; require __DIR__.'/../includes/layout_end.php'; }
function b_csrf(): void { if(!verifyCsrf($_POST['csrf_token']??null)){ http_response_code(419); exit('Jeton de sécurité invalide. Rechargez la page.'); } }
function b_status(string $s): string { $map=['EN_ATTENTE'=>'pending','APPROUVEE'=>'approved','REFUSEE'=>'rejected','TRAITEE'=>'done','PLANIFIEE'=>'planned','EN_COURS'=>'progress','TERMINEE'=>'done']; return $map[$s]??'neutral'; }
function b_status_label(string $s): string { return ['EN_ATTENTE'=>'En attente','APPROUVEE'=>'Approuvée','REFUSEE'=>'Refusée','TRAITEE'=>'Traitée','PLANIFIEE'=>'Planifiée','EN_COURS'=>'En cours','TERMINEE'=>'Terminée','PREVU'=>'Prévue','RECU'=>'Reçue'][$s]??$s; }
