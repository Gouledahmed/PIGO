<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireLogin();
$pdo = getPDO();
$user = currentUser();
$uid = (int)($user['id'] ?? $user['id_utilisateur'] ?? 0);
if ($uid < 1) { http_response_code(401); exit('Session utilisateur invalide.'); }
$errors=[]; $success='';
$defaults=['langue'=>'fr','theme'=>'clair','notifications_email'=>1,'notifications_systeme'=>1];
try {
    $q=$pdo->prepare('SELECT langue, theme, notifications_email, notifications_systeme FROM UTILISATEUR_PREFERENCE WHERE id_utilisateur=?');
    $q->execute([$uid]); $prefs=$q->fetch(PDO::FETCH_ASSOC) ?: $defaults;
} catch (PDOException $e) {
    error_log('[PIGO] Table UTILISATEUR_PREFERENCE absente ou inaccessible: '.$e->getMessage());
    $prefs=$defaults;
    $errors[]='La table des préférences n’est pas installée. Exécutez le script SQL fourni dans le paquet avant d’enregistrer.';
}
$csrf=csrfToken();
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verifyCsrf($_POST['csrf_token']??null)) $errors[]='Jeton de sécurité invalide. Rechargez la page.';
    else {
        $lang=(string)($_POST['langue']??'fr'); $theme=(string)($_POST['theme']??'clair');
        $email=isset($_POST['notifications_email'])?1:0; $system=isset($_POST['notifications_systeme'])?1:0;
        if(!in_array($lang,['fr','en'],true))$errors[]='Langue sélectionnée invalide.';
        if(!in_array($theme,['clair','sombre','systeme'],true))$errors[]='Thème sélectionné invalide.';
        if(!$errors){
            try {
                $s=$pdo->prepare('INSERT INTO UTILISATEUR_PREFERENCE (id_utilisateur,langue,theme,notifications_email,notifications_systeme) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE langue=VALUES(langue),theme=VALUES(theme),notifications_email=VALUES(notifications_email),notifications_systeme=VALUES(notifications_systeme)');
                $s->execute([$uid,$lang,$theme,$email,$system]);
                $prefs=['langue'=>$lang,'theme'=>$theme,'notifications_email'=>$email,'notifications_systeme'=>$system];
                $success='Vos préférences ont été enregistrées.';
            } catch(PDOException $e) { error_log('[PIGO] Sauvegarde préférences: '.$e->getMessage()); $errors[]='Impossible de sauvegarder les préférences. Vérifiez que la migration SQL est appliquée.'; }
        }
    }
}
$pageTitle='Paramètres'; $activeMenu='settings'; require_once __DIR__.'/../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/account-settings.css">
<section class="as-page"><header class="as-title"><div><span class="as-eyebrow">PERSONNALISATION</span><h1>Paramètres</h1><p>Configurez votre expérience PIGO.</p></div><div class="as-avatar" aria-hidden="true">⚙</div></header>
<?php if($success):?><div class="as-alert success" role="status"><?=e($success)?></div><?php endif;?><?php foreach($errors as $error):?><div class="as-alert error" role="alert"><?=e($error)?></div><?php endforeach;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e($csrf)?>"><div class="as-grid">
<section class="as-card"><h2>Affichage</h2><div class="as-fields"><label>Thème de l’interface<select name="theme"><option value="clair" <?=$prefs['theme']==='clair'?'selected':''?>>Clair</option><option value="sombre" <?=$prefs['theme']==='sombre'?'selected':''?>>Sombre</option><option value="systeme" <?=$prefs['theme']==='systeme'?'selected':''?>>Selon le système</option></select></label><label>Langue<select name="langue"><option value="fr" <?=$prefs['langue']==='fr'?'selected':''?>>Français</option><option value="en" <?=$prefs['langue']==='en'?'selected':''?>>English</option></select></label></div><p class="as-note">Le thème clair/sombre est appliqué à l’interface. La préférence de langue est sauvegardée; la traduction complète de tous les modules nécessitera un système de traduction global.</p></section>
<section class="as-card"><h2>Notifications</h2><label class="as-toggle"><span><strong>Notifications par email</strong><small>Autoriser les communications importantes par email.</small></span><input type="checkbox" name="notifications_email" value="1" <?=$prefs['notifications_email']?'checked':''?>></label><label class="as-toggle"><span><strong>Notifications dans PIGO</strong><small>Préférence pour les alertes et messages affichés dans l’application.</small></span><input type="checkbox" name="notifications_systeme" value="1" <?=$prefs['notifications_systeme']?'checked':''?>></label><p class="as-note">Ces préférences sont enregistrées. Le système de notification doit les respecter lorsqu’il sera intégré.</p></section>
<section class="as-card"><h2>Sécurité du compte</h2><p>Pour modifier votre mot de passe ou consulter les informations de votre compte, utilisez la page <a href="<?=e(BASE_URL)?>/mon_compte/index.php">Mon compte</a>.</p><div class="as-security-row"><span>Mot de passe</span><a class="as-btn secondary" href="<?=e(BASE_URL)?>/mon_compte/index.php#password">Gérer</a></div></section>
</div><button class="as-btn" type="submit">Enregistrer mes paramètres</button></form></section>
<?php require_once __DIR__ . '/../includes/layout_end.php'; ?>
