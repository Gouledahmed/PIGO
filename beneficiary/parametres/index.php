<?php
require_once __DIR__.'/../common.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 b_csrf();$current=$_POST['current_password']??'';$new=$_POST['new_password']??'';$confirm=$_POST['confirm_password']??'';
 $q=$pdo->prepare('SELECT mot_de_passe FROM UTILISATEUR WHERE id_utilisateur=?');$q->execute([$cu['id']]);$hash=(string)$q->fetchColumn();
 if(!password_verify($current,$hash))$errors[]='Le mot de passe actuel est incorrect.';
 if(strlen($new)<8)$errors[]='Le nouveau mot de passe doit contenir au moins 8 caractères.';
 if($new!==$confirm)$errors[]='La confirmation du mot de passe ne correspond pas.';
 if(!$errors){$up=$pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe=? WHERE id_utilisateur=?');$up->execute([password_hash($new,PASSWORD_DEFAULT),$cu['id']]);b_flash('Mot de passe modifié avec succès.');redirect(BASE_URL.'/beneficiary/parametres/index.php');}
}
b_header('Paramètres','settings','Gérez la sécurité de votre compte bénéficiaire.');
?><section class="b-card b-form-card"><h2>Changer le mot de passe</h2><?php if($errors):?><div class="b-alert b-alert-error"><ul><?php foreach($errors as $er):?><li><?=e($er)?></li><?php endforeach?></ul></div><?php endif?><form method="post"><?=csrfField()?><label>Mot de passe actuel<span class="required"> *</span><input type="password" name="current_password" autocomplete="current-password" required></label><label>Nouveau mot de passe<span class="required"> *</span><input type="password" name="new_password" autocomplete="new-password" minlength="8" required><small class="b-help">8 caractères minimum.</small></label><label>Confirmer le nouveau mot de passe<span class="required"> *</span><input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required></label><div class="b-form-actions"><button class="b-btn b-primary" type="submit">Modifier le mot de passe</button></div></form></section><section class="b-card"><h2>Informations de sécurité</h2><ul><li>Ne partagez pas votre mot de passe.</li><li>Utilisez un mot de passe unique.</li><li>Déconnectez-vous après avoir utilisé un appareil partagé.</li></ul></section><?php b_footer();
