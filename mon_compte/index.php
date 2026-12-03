<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';
requireLogin();
$pdo = getPDO();
$sessionUser = currentUser();
$uid = (int)($sessionUser['id'] ?? $sessionUser['id_utilisateur'] ?? 0);
if ($uid < 1) { http_response_code(401); exit('Session utilisateur invalide.'); }
$stmt = $pdo->prepare('SELECT id_utilisateur, nom, prenom, email, telephone, date_creation, statut, mot_de_passe FROM UTILISATEUR WHERE id_utilisateur = ?');
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) { http_response_code(404); exit('Compte introuvable.'); }
$roles = (array)($_SESSION['roles'] ?? $sessionUser['roles'] ?? []);
$activeRole = (string)($_SESSION['active_role'] ?? $sessionUser['active_role'] ?? '');
$csrf = csrfToken();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Jeton de sécurité invalide. Rechargez la page et réessayez.';
    } elseif ($action === 'profile') {
        $nom = trim((string)($_POST['nom'] ?? ''));
        $prenom = trim((string)($_POST['prenom'] ?? ''));
        $telephone = trim((string)($_POST['telephone'] ?? ''));
        if ($nom === '' || $prenom === '') $errors[] = 'Le nom et le prénom sont obligatoires.';
        if (mb_strlen($nom) > 100 || mb_strlen($prenom) > 100) $errors[] = 'Le nom et le prénom doivent contenir au maximum 100 caractères.';
        if ($telephone !== '' && !preg_match('/^[0-9+().\s-]{5,20}$/', $telephone)) $errors[] = 'Le numéro de téléphone doit contenir entre 5 et 20 caractères valides.';
        if (!$errors) {
            $upd = $pdo->prepare('UPDATE UTILISATEUR SET nom = ?, prenom = ?, telephone = ? WHERE id_utilisateur = ?');
            $upd->execute([$nom, $prenom, $telephone !== '' ? $telephone : null, $uid]);
            $user['nom'] = $nom; $user['prenom'] = $prenom; $user['telephone'] = $telephone;
            // Actualise les valeurs de session utilisées par le header/sidebar.
            $_SESSION['user_name'] = trim($prenom . ' ' . $nom);
            $_SESSION['name'] = trim($prenom . ' ' . $nom);
            $success = 'Vos informations personnelles ont été mises à jour.';
        }
    } elseif ($action === 'password') {
        $old = (string)($_POST['ancien_mot_de_passe'] ?? '');
        $new = (string)($_POST['nouveau_mot_de_passe'] ?? '');
        $confirm = (string)($_POST['confirmation'] ?? '');
        if (!password_verify($old, (string)$user['mot_de_passe'])) $errors[] = 'L’ancien mot de passe est incorrect.';
        if (strlen($new) < 10) $errors[] = 'Le nouveau mot de passe doit contenir au moins 10 caractères.';
        if ($new !== $confirm) $errors[] = 'La confirmation du nouveau mot de passe ne correspond pas.';
        if ($new !== '' && $new === $old) $errors[] = 'Le nouveau mot de passe doit être différent de l’ancien.';
        if (!$errors) {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe = ? WHERE id_utilisateur = ?');
            $upd->execute([$hash, $uid]);
            $user['mot_de_passe'] = $hash;
            $success = 'Votre mot de passe a été modifié avec succès.';
        }
    } else {
        $errors[] = 'Action inconnue.';
    }
}
$pageTitle = 'Mon compte';
$activeMenu = 'account';
require_once __DIR__ . '/../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/account-settings.css">
<section class="as-page">
  <header class="as-title"><div><span class="as-eyebrow">ESPACE PERSONNEL</span><h1>Mon compte</h1><p>Consultez et mettez à jour vos informations personnelles.</p></div><div class="as-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string)$user['prenom'],0,1).mb_substr((string)$user['nom'],0,1))) ?></div></header>
  <?php if ($success): ?><div class="as-alert success" role="status"><?= e($success) ?></div><?php endif; ?>
  <?php foreach ($errors as $error): ?><div class="as-alert error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
  <div class="as-grid">
    <section class="as-card"><h2>Informations personnelles</h2><p class="as-card-intro">Ces informations permettent de vous identifier dans PIGO.</p>
      <form method="post"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="profile">
        <div class="as-fields"><label>Nom *<input name="nom" maxlength="100" required autocomplete="family-name" value="<?= e((string)$user['nom']) ?>"></label><label>Prénom *<input name="prenom" maxlength="100" required autocomplete="given-name" value="<?= e((string)$user['prenom']) ?>"></label><label>Email <span class="as-label-note">Non modifiable</span><input type="email" value="<?= e((string)$user['email']) ?>" disabled></label><label>Téléphone<input name="telephone" maxlength="20" autocomplete="tel" value="<?= e((string)($user['telephone'] ?? '')) ?>" placeholder="+253 …"></label></div>
        <button class="as-btn" type="submit">Enregistrer les informations</button>
      </form>
    </section>
    <section class="as-card"><h2>Informations du compte</h2><div class="as-info"><div><span>Rôle actif</span><strong><?= e($activeRole !== '' ? $activeRole : 'Non sélectionné') ?></strong></div><div><span>Rôles attribués</span><strong><?= e(implode(', ', $roles) ?: '—') ?></strong></div><div><span>Statut</span><strong class="as-status <?= $user['statut']==='ACTIF'?'is-active':'is-inactive' ?>"><?= e((string)$user['statut']) ?></strong></div><div><span>Compte créé le</span><strong><?= e($user['date_creation'] ? date('d/m/Y à H:i', strtotime((string)$user['date_creation'])) : '—') ?></strong></div></div></section>
    <section class="as-card as-password" id="password"><h2>Sécurité — Changer le mot de passe</h2><p class="as-card-intro">Pour votre sécurité, l’ancien mot de passe est requis.</p><form method="post"><input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="password"><div class="as-fields"><label>Mot de passe actuel<input type="password" name="ancien_mot_de_passe" autocomplete="current-password" required></label><label>Nouveau mot de passe<input type="password" name="nouveau_mot_de_passe" minlength="10" autocomplete="new-password" required><small>10 caractères minimum</small></label><label>Confirmer le nouveau mot de passe<input type="password" name="confirmation" minlength="10" autocomplete="new-password" required></label></div><button class="as-btn secondary" type="submit">Modifier le mot de passe</button></form></section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/layout_end.php'; ?>
