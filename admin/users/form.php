<?php
declare(strict_types=1);
require_once __DIR__ . '/../../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo = getPDO();
$id = (int)($_GET['id'] ?? 0);
$editing = $id > 0;
$error = '';
$isAdmin = (currentUser()['active_role'] ?? null) === 'ADMINISTRATEUR';
$roles = $pdo->query("SELECT id_role, nom_role FROM `ROLE` ORDER BY nom_role")->fetchAll();
if (!$isAdmin) { // un rôle personnalisé ne peut pas créer d'administrateur
    $roles = array_values(array_filter($roles, static fn($r) => $r['nom_role'] !== 'ADMINISTRATEUR'));
}
$allowedRoleIds = array_map(static fn($r) => (int)$r['id_role'], $roles);
$user = ['nom'=>'','prenom'=>'','email'=>'','telephone'=>'','statut'=>'ACTIF'];
$selected = [];

if ($editing) {
    $st = $pdo->prepare("SELECT * FROM UTILISATEUR WHERE id_utilisateur=?");
    $st->execute([$id]);
    $user = $st->fetch();
    if (!$user) { http_response_code(404); exit('Utilisateur introuvable'); }
    $st = $pdo->prepare("SELECT id_role FROM POSSEDER WHERE id_utilisateur=?");
    $st->execute([$id]);
    $selected = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    if (!$isAdmin) { // compte administrateur : réservé aux administrateurs
        $adm = $pdo->prepare("SELECT COUNT(*) FROM POSSEDER p JOIN `ROLE` r ON r.id_role=p.id_role WHERE p.id_utilisateur=? AND r.nom_role='ADMINISTRATEUR'");
        $adm->execute([$id]);
        if ((int)$adm->fetchColumn() > 0) denyAccess();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Jeton de sécurité invalide. Rechargez la page.';
    } else {
        $nom = trim((string)($_POST['nom'] ?? ''));
        $prenom = trim((string)($_POST['prenom'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $telephone = trim((string)($_POST['telephone'] ?? ''));
        $statut = (string)($_POST['statut'] ?? 'ACTIF');
        $password = (string)($_POST['password'] ?? '');
        $roleIds = array_values(array_unique(array_map('intval', (array)($_POST['roles'] ?? []))));

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180 || !in_array($statut, ['ACTIF','INACTIF'], true)) {
            $error = 'Vérifiez les champs obligatoires et l’adresse email.';
        } elseif (!$editing && strlen($password) < 8) {
            $error = 'Le mot de passe initial doit contenir au moins 8 caractères.';
        } elseif ($editing && $id === (int)currentUser()['id'] && $statut !== 'ACTIF') {
            $error = 'Vous ne pouvez pas désactiver votre propre compte.';
        } elseif (array_diff($roleIds, $allowedRoleIds)) {
            $error = 'Vous n\'avez pas le droit d\'attribuer ce rôle.';
        } elseif (!$roleIds) {
            $error = 'Attribuez au moins un rôle au compte.';
        } else {
            $in = implode(',', array_fill(0, count($roleIds), '?'));
            $check = $pdo->prepare("SELECT COUNT(*) FROM `ROLE` WHERE id_role IN ($in)");
            $check->execute($roleIds);
            if ((int)$check->fetchColumn() !== count($roleIds)) {
                $error = 'Un rôle sélectionné est invalide.';
            } else {
                try {
                    $pdo->beginTransaction();
                    if ($editing) {
                        $sql = "UPDATE UTILISATEUR SET nom=?,prenom=?,email=?,telephone=?,statut=?" . ($password !== '' ? ",mot_de_passe=?" : "") . " WHERE id_utilisateur=?";
                        $vals = [$nom,$prenom,$email,$telephone ?: null,$statut];
                        if ($password !== '') {
                            if (strlen($password) < 8) throw new RuntimeException('Le nouveau mot de passe doit contenir au moins 8 caractères.');
                            $vals[] = password_hash($password, PASSWORD_DEFAULT);
                        }
                        $vals[] = $id;
                        $pdo->prepare($sql)->execute($vals);
                        $pdo->prepare("DELETE FROM POSSEDER WHERE id_utilisateur=?")->execute([$id]);
                    } else {
                        $pdo->prepare("INSERT INTO UTILISATEUR(nom,prenom,email,mot_de_passe,telephone,statut) VALUES(?,?,?,?,?,?)")
                            ->execute([$nom,$prenom,$email,password_hash($password,PASSWORD_DEFAULT),$telephone ?: null,$statut]);
                        $id = (int)$pdo->lastInsertId();
                    }

                    $ins = $pdo->prepare("INSERT INTO POSSEDER(id_utilisateur,id_role) VALUES(?,?)");
                    foreach ($roleIds as $rid) $ins->execute([$id,$rid]);

                    // Crée automatiquement le profil métier associé à chaque rôle choisi.
                    // Ne crée pas de doublon si le profil existe déjà.
                    $roleNameStmt = $pdo->prepare("SELECT nom_role FROM `ROLE` WHERE id_role=?");
                    foreach ($roleIds as $rid) {
                        $roleNameStmt->execute([$rid]);
                        $roleName = (string)$roleNameStmt->fetchColumn();
                        if ($roleName === 'BENEFICIAIRE') {
                            $exists = $pdo->prepare("SELECT 1 FROM BENEFICIAIRE WHERE id_utilisateur=?");
                            $exists->execute([$id]);
                            if (!$exists->fetchColumn()) $pdo->prepare("INSERT INTO BENEFICIAIRE(id_utilisateur) VALUES(?)")->execute([$id]);
                        } elseif ($roleName === 'BENEVOLE') {
                            $exists = $pdo->prepare("SELECT 1 FROM BENEVOLE WHERE id_utilisateur=?");
                            $exists->execute([$id]);
                            if (!$exists->fetchColumn()) $pdo->prepare("INSERT INTO BENEVOLE(id_utilisateur) VALUES(?)")->execute([$id]);
                        } elseif ($roleName === 'DONATEUR') {
                            $exists = $pdo->prepare("SELECT 1 FROM DONATEUR WHERE id_utilisateur=?");
                            $exists->execute([$id]);
                            if (!$exists->fetchColumn()) $pdo->prepare("INSERT INTO DONATEUR(id_utilisateur) VALUES(?)")->execute([$id]);
                        }
                    }

                    $pdo->commit();
                    redirect('/admin/users/index.php?saved=1');
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $error = ($e instanceof PDOException && str_contains($e->getMessage(), '1062'))
                        ? 'Cette adresse email est déjà utilisée.'
                        : $e->getMessage();
                }
            }
        }
        $user = ['nom'=>$nom,'prenom'=>$prenom,'email'=>$email,'telephone'=>$telephone,'statut'=>$statut];
        $selected = $roleIds;
    }
}

$pageTitle = $editing ? 'Modifier un utilisateur' : 'Ajouter un utilisateur';
$activeMenu = 'users.all';
require __DIR__ . '/../../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?=e(BASE_URL)?>/assets/css/users.css">
<section class="users-page"><header class="users-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1><?=$editing?'Modifier le compte':'Créer un compte utilisateur'?></h1><p class="muted">Les mots de passe sont stockés sous forme de hash sécurisé. Le profil associé au rôle est créé automatiquement.</p></div><a class="u-btn light" href="index.php">← Retour à la liste</a></header>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<form class="user-form" method="post"><?=csrfField()?>
<div class="form-grid"><label>Nom *<input name="nom" maxlength="100" required value="<?=e($user['nom'])?>"></label><label>Prénom *<input name="prenom" maxlength="100" required value="<?=e($user['prenom'])?>"></label><label>Email *<input type="email" name="email" maxlength="180" required value="<?=e($user['email'])?>"></label><label>Téléphone<input name="telephone" maxlength="20" value="<?=e($user['telephone']??'')?>"></label>
<label><?=$editing?'Nouveau mot de passe (laisser vide pour conserver)':'Mot de passe initial *' ?><input type="password" name="password" minlength="8" <?=$editing?'':'required'?> autocomplete="new-password"></label><label>Statut<select name="statut"><option value="ACTIF" <?=$user['statut']==='ACTIF'?'selected':''?>>Actif</option><option value="INACTIF" <?=$user['statut']==='INACTIF'?'selected':''?>>Inactif</option></select></label></div>
<fieldset class="role-fieldset"><legend>Rôles attribués *</legend><p class="muted">Si un seul rôle est attribué, l'utilisateur sera envoyé directement dans son espace après connexion. Avec plusieurs rôles, il devra choisir son espace.</p><div class="role-grid"><?php foreach($roles as $r):?><label class="role-option"><input type="checkbox" name="roles[]" value="<?=$r['id_role']?>" <?=in_array((int)$r['id_role'],$selected,true)?'checked':''?>><span><strong><?=e($r['nom_role'])?></strong></span></label><?php endforeach;?></div></fieldset>
<div class="form-actions"><a class="u-btn light" href="index.php">Annuler</a><button class="u-btn primary" type="submit"><?=$editing?'Enregistrer les modifications':'Créer le compte'?></button></div></form></section>
<?php require __DIR__ . '/../../includes/layout_end.php'; ?>
