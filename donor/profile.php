<?php
require_once __DIR__ . '/common.php';
$st = $pdo->prepare('SELECT nom,prenom,email,telephone FROM UTILISATEUR WHERE id_utilisateur=?'); $st->execute([$cu['id']]); $u = $st->fetch(PDO::FETCH_ASSOC);
$types = ['Particulier', 'Organisation', 'Entreprise'];
$errors = [];
$f = ['prenom' => $u['prenom'], 'nom' => $u['nom'], 'telephone' => (string)$u['telephone'], 'adresse' => (string)$donor['adresse'], 'type_donateur' => (string)$donor['type_donateur']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    d_csrf();
    foreach ($f as $k => $v) { $f[$k] = trim((string)($_POST[$k] ?? '')); }
    if ($f['prenom'] === '' || $f['nom'] === '') { $errors[] = 'Le nom et le prénom sont obligatoires.'; }
    if (mb_strlen($f['prenom']) > 100 || mb_strlen($f['nom']) > 100) { $errors[] = 'Nom et prénom : 100 caractères maximum.'; }
    if (mb_strlen($f['telephone']) > 20) { $errors[] = 'Téléphone : 20 caractères maximum.'; }
    if (mb_strlen($f['adresse']) > 255) { $errors[] = 'Adresse : 255 caractères maximum.'; }
    if ($f['type_donateur'] !== '' && !in_array($f['type_donateur'], $types, true)) { $errors[] = 'Type de donateur invalide.'; }
    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE UTILISATEUR SET nom=?,prenom=?,telephone=? WHERE id_utilisateur=?')->execute([$f['nom'], $f['prenom'], $f['telephone'] ?: null, $cu['id']]);
            $pdo->prepare('UPDATE DONATEUR SET adresse=?,type_donateur=? WHERE id_donateur=?')->execute([$f['adresse'] ?: null, $f['type_donateur'] ?: null, $donId]);
            $pdo->commit();
            $_SESSION['user_name'] = trim($f['prenom'] . ' ' . $f['nom']);
            d_flash('Votre profil a été mis à jour.');
            redirect('/donor/profile.php');
        } catch (Throwable $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); } error_log('[PIGO donor profile] ' . $e->getMessage()); $errors[] = 'Impossible d’enregistrer vos informations.'; }
    }
}
d_header('Mon profil', 'profile', 'Vos informations de donateur.');
?>
<div class="v-card d-form-card">
  <?php if ($errors): ?><div class="v-alert v-alert-error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
  <form method="post" class="d-form"><?= csrfField() ?>
    <div class="d-grid">
      <label>Prénom *<input name="prenom" maxlength="100" required value="<?= e($f['prenom']) ?>"></label>
      <label>Nom *<input name="nom" maxlength="100" required value="<?= e($f['nom']) ?>"></label>
      <label>Adresse email<input value="<?= e($u['email']) ?>" disabled><small>L’email sert à la connexion : contactez l’administration pour le modifier.</small></label>
      <label>Téléphone<input name="telephone" maxlength="20" value="<?= e($f['telephone']) ?>" placeholder="+253 …"></label>
      <label>Type de donateur<select name="type_donateur"><option value="">— Non précisé —</option><?php foreach ($types as $t): ?><option <?= $f['type_donateur'] === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></label>
      <label>Adresse<input name="adresse" maxlength="255" value="<?= e($f['adresse']) ?>"></label>
    </div>
    <p class="d-note">Membre depuis le <?= e(d_date($donor['date_inscription'])) ?> · Pour changer votre mot de passe : <a class="d-link" href="<?= e(BASE_URL) ?>/mon_compte/index.php">Mon compte</a></p>
    <div class="d-submit"><button class="v-btn" type="submit">Enregistrer</button></div>
  </form>
</div>
<?php d_footer();
