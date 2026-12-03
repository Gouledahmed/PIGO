<?php
declare(strict_types=1);
/**
 * PIGO — Gestion des rôles : créer, modifier, supprimer un rôle.
 * Parcours : 1) créer le rôle ici  2) l'attribuer à un utilisateur (Utilisateurs > Modifier)
 *            3) cocher ses droits dans « Permissions ».
 * Les 4 rôles de base (ROLE_SPACES) ne peuvent être ni renommés ni supprimés.
 */
require_once __DIR__ . '/../../core/auth.php';
requireRole('ADMINISTRATEUR');
$pdo = getPDO();

$baseRoles = array_keys(ROLE_SPACES);

/** Nom technique d'un rôle : majuscules, sans accents, chiffres et underscores. Ex. « Directeur adjoint » => DIRECTEUR_ADJOINT */
function normaliserNomRole(string $nom): string
{
    $nom = trim($nom);
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nom);
    if ($ascii !== false && $ascii !== '') {
        $nom = $ascii;
    }
    $nom = strtoupper($nom);
    $nom = preg_replace('/[^A-Z0-9]+/', '_', $nom) ?? '';
    return trim($nom, '_');
}

$error = '';
$editId = (int) ($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Jeton de sécurité invalide. Rechargez la page.';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        $id     = (int) ($_POST['id'] ?? 0);

        $row = null;
        if ($id > 0) {
            $st = $pdo->prepare('SELECT id_role, nom_role FROM `ROLE` WHERE id_role = ?');
            $st->execute([$id]);
            $row = $st->fetch() ?: null;
        }

        try {
            if ($action === 'create' || $action === 'update') {
                $nom  = normaliserNomRole((string) ($_POST['nom_role'] ?? ''));
                $desc = trim((string) ($_POST['description'] ?? ''));

                if (mb_strlen($desc) > 255) {
                    $error = 'La description ne doit pas dépasser 255 caractères.';
                } elseif ($action === 'create') {
                    if (strlen($nom) < 3 || strlen($nom) > 80) {
                        $error = 'Le nom du rôle doit contenir entre 3 et 80 caractères (lettres et chiffres).';
                    } else {
                        $pdo->prepare('INSERT INTO `ROLE`(nom_role, description) VALUES(?, ?)')
                            ->execute([$nom, $desc !== '' ? $desc : null]);
                        $newId = (int) $pdo->lastInsertId();
                        $_SESSION['roles_flash'] = 'Rôle « ' . $nom . ' » créé. Vous pouvez maintenant lui cocher ses permissions.';
                        redirect('/admin/roles/index.php?created=' . $newId);
                    }
                } else { // update
                    if (!$row) {
                        $error = 'Rôle introuvable.';
                    } else {
                        $isBase = in_array($row['nom_role'], $baseRoles, true);
                        if ($isBase) {
                            // Rôle de base : seule la description est modifiable.
                            $pdo->prepare('UPDATE `ROLE` SET description = ? WHERE id_role = ?')
                                ->execute([$desc !== '' ? $desc : null, $id]);
                        } else {
                            if (strlen($nom) < 3 || strlen($nom) > 80) {
                                throw new RuntimeException('Le nom du rôle doit contenir entre 3 et 80 caractères (lettres et chiffres).');
                            }
                            if (in_array($nom, $baseRoles, true)) {
                                throw new RuntimeException('Ce nom est réservé à un rôle de base.');
                            }
                            $pdo->prepare('UPDATE `ROLE` SET nom_role = ?, description = ? WHERE id_role = ?')
                                ->execute([$nom, $desc !== '' ? $desc : null, $id]);
                        }
                        $_SESSION['roles_flash'] = 'Rôle mis à jour.';
                        redirect('/admin/roles/index.php');
                    }
                }
            } elseif ($action === 'delete') {
                if (!$row) {
                    $error = 'Rôle introuvable.';
                } elseif (in_array($row['nom_role'], $baseRoles, true)) {
                    $error = 'Un rôle de base ne peut pas être supprimé.';
                } else {
                    $c = $pdo->prepare('SELECT COUNT(*) FROM POSSEDER WHERE id_role = ?');
                    $c->execute([$id]);
                    if ((int) $c->fetchColumn() > 0) {
                        $error = 'Ce rôle est encore attribué à des utilisateurs : retirez-le d\'abord de leurs comptes.';
                    } else {
                        $pdo->prepare('DELETE FROM `ROLE` WHERE id_role = ?')->execute([$id]); // AUTORISER est nettoyé en cascade
                        $_SESSION['roles_flash'] = 'Rôle « ' . $row['nom_role'] . ' » supprimé.';
                        redirect('/admin/roles/index.php');
                    }
                }
            }
        } catch (Throwable $e) {
            if ($e instanceof PDOException && ((string) $e->getCode() === '23000' || str_contains($e->getMessage(), '1062'))) {
                $error = 'Un rôle portant ce nom existe déjà.';
            } else {
                $error = $e->getMessage();
            }
        }
        if ($error !== '' && $action === 'update') {
            $editId = $id;
        }
    }
}

$flash = (string) ($_SESSION['roles_flash'] ?? '');
unset($_SESSION['roles_flash']);
$createdId = (int) ($_GET['created'] ?? 0);

$roles = $pdo->query(
    'SELECT r.id_role, r.nom_role, r.description,
            (SELECT COUNT(*) FROM POSSEDER p WHERE p.id_role = r.id_role) AS nb_users,
            (SELECT COUNT(*) FROM AUTORISER a WHERE a.id_role = r.id_role) AS nb_droits
     FROM `ROLE` r ORDER BY r.nom_role'
)->fetchAll();

$totalDroits = (int) $pdo->query('SELECT COUNT(*) FROM DROIT')->fetchColumn();

$editRow = null;
foreach ($roles as $r) {
    if ((int) $r['id_role'] === $editId) {
        $editRow = $r;
    }
}
$editIsBase = $editRow !== null && in_array($editRow['nom_role'], $baseRoles, true);

$pageTitle  = 'Rôles';
$activeMenu = 'users.roles';
require __DIR__ . '/../../includes/layout_start.php';
?>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/users.css">
<style>
.role-card{background:#fff;border:1px solid #dce4f1;border-radius:18px;padding:22px;margin:0 0 20px}
.role-card h2{margin:0 0 6px;color:#33927a;font-size:1.15rem}
.role-form{display:grid;grid-template-columns:minmax(220px,1fr) minmax(260px,2fr) auto;gap:14px;align-items:end}
.role-form label{display:flex;flex-direction:column;gap:6px;font-weight:600;font-size:.92rem;color:#34415b}
.role-form input{padding:12px;border:1px solid #d8e1ef;border-radius:12px;font:inherit}
.role-form input:focus{outline:2px solid #4bd2b0;border-color:#4bd2b0}
.role-alert{padding:14px 18px;border-radius:12px;margin:0 0 16px}
.role-alert.ok{background:#e9f8ef;color:#17663c}
.role-alert.err{background:#fff0f0;color:#9a2828}
.role-tag{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.78rem;font-weight:700}
.role-tag.base{background:#eaf9f5;color:#33927a}
.role-tag.custom{background:#e3f1fd;color:#1c63a8}
.role-count a{font-weight:700;color:#33927a;text-decoration:none}
.role-row-new td{background:#fafefd}
.role-steps{display:flex;gap:10px;flex-wrap:wrap;margin:0 0 20px;padding:0;list-style:none;counter-reset:s}
.role-steps li{counter-increment:s;background:#fff;border:1px solid #dce4f1;border-radius:12px;padding:10px 14px;font-size:.9rem;color:#34415b}
.role-steps li::before{content:counter(s);display:inline-flex;width:22px;height:22px;border-radius:50%;background:#28b894;color:#fff;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;margin-right:8px}
@media(max-width:800px){.role-form{grid-template-columns:1fr}}
</style>
<section class="users-page">
<header class="users-heading"><div><p class="eyebrow">ADMINISTRATION · SÉCURITÉ</p><h1>Rôles</h1><p class="muted">Créez les rôles de votre ONG (directeur, adjoint, comptable…), attribuez-les aux utilisateurs, puis définissez leurs permissions.</p></div><a class="u-btn primary" href="<?= e(BASE_URL) ?>/admin/users/roles.php">Gérer les permissions →</a></header>

<ol class="role-steps">
  <li>Créer le rôle (ci-dessous)</li>
  <li>L'attribuer à un utilisateur : <a href="<?= e(BASE_URL) ?>/admin/users/form.php">Utilisateurs › Ajouter / Modifier</a></li>
  <li>Cocher ses droits d'accès dans <a href="<?= e(BASE_URL) ?>/admin/users/roles.php">Permissions</a></li>
</ol>

<?php if ($flash !== ''): ?><div class="role-alert ok"><?= e($flash) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="role-alert err"><?= e($error) ?></div><?php endif; ?>

<div class="role-card">
<?php if ($editRow): ?>
  <h2>Modifier le rôle « <?= e($editRow['nom_role']) ?> »</h2>
  <?php if ($editIsBase): ?><p class="muted">Rôle de base : seul le texte de description peut être modifié.</p><?php endif; ?>
  <form method="post" class="role-form"><?= csrfField() ?>
    <input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int) $editRow['id_role'] ?>">
    <label>Nom du rôle<input name="nom_role" maxlength="80" required value="<?= e($editRow['nom_role']) ?>" <?= $editIsBase ? 'readonly' : '' ?>></label>
    <label>Description<input name="description" maxlength="255" value="<?= e($editRow['description'] ?? '') ?>"></label>
    <div><button class="u-btn primary" type="submit">Enregistrer</button> <a class="u-btn light" href="<?= e(BASE_URL) ?>/admin/roles/index.php">Annuler</a></div>
  </form>
<?php else: ?>
  <h2>Créer un nouveau rôle</h2>
  <p class="muted">Le nom est enregistré en majuscules, sans accents (ex. « Directeur adjoint » devient DIRECTEUR_ADJOINT).</p>
  <form method="post" class="role-form"><?= csrfField() ?>
    <input type="hidden" name="action" value="create">
    <label>Nom du rôle *<input name="nom_role" maxlength="80" required placeholder="Ex. Directeur" value="<?= $error !== '' ? e((string) ($_POST['nom_role'] ?? '')) : '' ?>"></label>
    <label>Description<input name="description" maxlength="255" placeholder="Ex. Supervise l'ensemble des projets" value="<?= $error !== '' ? e((string) ($_POST['description'] ?? '')) : '' ?>"></label>
    <div><button class="u-btn primary" type="submit">＋ Créer le rôle</button></div>
  </form>
<?php endif; ?>
</div>

<div class="users-table-wrap"><table class="users-table"><thead><tr><th>Rôle</th><th>Description</th><th>Type</th><th>Utilisateurs</th><th>Droits</th><th>Actions</th></tr></thead><tbody>
<?php if (!$roles): ?><tr><td colspan="6" class="empty">Aucun rôle.</td></tr><?php endif; ?>
<?php foreach ($roles as $r):
    $isBase = in_array($r['nom_role'], $baseRoles, true);
    $isNew  = (int) $r['id_role'] === $createdId; ?>
<tr class="<?= $isNew ? 'role-row-new' : '' ?>">
  <td><strong><?= e($r['nom_role']) ?></strong><small>ID #<?= (int) $r['id_role'] ?></small></td>
  <td><?= e($r['description'] ?: '—') ?></td>
  <td><span class="role-tag <?= $isBase ? 'base' : 'custom' ?>"><?= $isBase ? 'Rôle de base' : 'Personnalisé' ?></span></td>
  <td class="role-count"><a href="<?= e(BASE_URL) ?>/admin/users/index.php?role=<?= (int) $r['id_role'] ?>"><?= (int) $r['nb_users'] ?> compte(s)</a></td>
  <td><?= (int) $r['nb_droits'] ?> / <?= $totalDroits ?></td>
  <td class="actions">
    <a class="u-btn small" href="<?= e(BASE_URL) ?>/admin/users/roles.php?role=<?= (int) $r['id_role'] ?>">Permissions</a>
    <a class="u-btn small light" href="?edit=<?= (int) $r['id_role'] ?>">Modifier</a>
    <?php if (!$isBase): ?>
      <?php if ((int) $r['nb_users'] === 0): ?>
      <form method="post" onsubmit="return confirm('Supprimer définitivement le rôle <?= e($r['nom_role']) ?> ?')"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id_role'] ?>"><button class="u-btn small danger" type="submit">Supprimer</button></form>
      <?php else: ?><span class="muted" title="Retirez d'abord ce rôle des utilisateurs">Utilisé</span><?php endif; ?>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</section>
<?php require __DIR__ . '/../../includes/layout_end.php'; ?>
