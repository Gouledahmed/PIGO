<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo = getPDO();

function module_e(mixed $v): string { return e((string)$v); }
function module_csrf_check(): void {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) { http_response_code(419); exit('Jeton CSRF invalide. Rechargez la page et recommencez.'); }
}
function module_user_create(PDO $pdo, array $d, string $role): int {
    // La transaction est gérée par le formulaire appelant pour inclure profil + compte + rôle.
    $s=$pdo->prepare("INSERT INTO UTILISATEUR(nom,prenom,email,mot_de_passe,telephone,statut) VALUES(?,?,?,?,?,'ACTIF')");
    $s->execute([$d['nom'],$d['prenom'],$d['email'],password_hash($d['password'],PASSWORD_DEFAULT),$d['telephone'] ?: null]);
    $uid=(int)$pdo->lastInsertId();
    $r=$pdo->prepare('SELECT id_role FROM `ROLE` WHERE nom_role=?'); $r->execute([$role]); $rid=$r->fetchColumn();
    if(!$rid) throw new RuntimeException("Le rôle $role doit exister dans ROLE.");
    $pdo->prepare('INSERT INTO POSSEDER(id_utilisateur,id_role) VALUES(?,?)')->execute([$uid,$rid]);
    return $uid;
}
function module_validate_user(array $d, bool $editing): array {
    $errors=[];
    if($d['nom']==='' || $d['prenom']==='') $errors[]='Nom et prénom sont obligatoires.';
    if(mb_strlen($d['nom'])>100 || mb_strlen($d['prenom'])>100) $errors[]='Nom et prénom ne doivent pas dépasser 100 caractères.';
    if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL) || mb_strlen($d['email'])>180) $errors[]='Adresse email invalide (180 caractères maximum).';
    if(mb_strlen($d['telephone'])>20) $errors[]='Le téléphone ne doit pas dépasser 20 caractères.';
    if(!$editing && strlen($d['password'])<8) $errors[]='Le mot de passe doit contenir au moins 8 caractères.';
    return $errors;
}
function module_is_duplicate(Throwable $e): bool { return $e instanceof PDOException && ($e->getCode()==='23000' || (isset($e->errorInfo[1]) && (int)$e->errorInfo[1]===1062)); }
function module_flash(string $msg): void { $_SESSION['module_flash']=$msg; }
function module_show_flash(): void { if(!empty($_SESSION['module_flash'])) { echo '<div class="m-alert">'.e($_SESSION['module_flash']).'</div>'; unset($_SESSION['module_flash']); } }
function module_header(string $title,string $active,string $subtitle=''): void {
    global $pageTitle,$activeMenu; $pageTitle=$title;$activeMenu=$active;require __DIR__.'/../includes/layout_start.php';
    echo '<link rel="stylesheet" href="'.e(BASE_URL).'/assets/css/modules.css">';
    echo '<section class="m-page"><header class="m-heading"><div><p class="m-eyebrow">ADMINISTRATION · PIGO</p><h1>'.e($title).'</h1><p class="m-muted">'.e($subtitle).'</p></div></header>';module_show_flash();
}
function module_footer(): void { echo '</section>';require __DIR__.'/../includes/layout_end.php'; }
