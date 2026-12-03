<?php
require_once __DIR__ . '/common.php';
$projets = $pdo->query("SELECT id_projet, nom_projet, statut FROM PROJET ORDER BY nom_projet")->fetchAll(PDO::FETCH_ASSOC);
$old = ['type_don' => 'FINANCIER', 'montant' => '', 'mode_paiement' => 'VIREMENT', 'reference' => '', 'projet' => '', 'description' => '', 'message' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    d_csrf();
    foreach ($old as $k => $v) { $old[$k] = trim((string)($_POST[$k] ?? $v)); }
    $type = $old['type_don'];
    $projetNom = '';
    if (!isset(DONOR_TYPE_LABELS[$type])) { $errors[] = 'Choisissez un type de don valide.'; }
    if ($old['projet'] !== '') {
        foreach ($projets as $p) { if ((string)$p['id_projet'] === $old['projet']) { $projetNom = (string)$p['nom_projet']; } }
        if ($projetNom === '') { $errors[] = 'Le projet choisi n’est pas valide.'; }
    }
    if (mb_strlen($old['message']) > 600 || mb_strlen($old['description']) > 600) { $errors[] = 'Les textes sont limités à 600 caractères.'; }
    $montant = null;
    if ($type === 'FINANCIER') {
        if ($old['montant'] === '' || !is_numeric($old['montant']) || (float)$old['montant'] <= 0 || (float)$old['montant'] > 99999999) { $errors[] = 'Le montant doit être un nombre supérieur à zéro (maximum 99 999 999 FDJ).'; }
        else { $montant = round((float)$old['montant'], 2); }
        if (!isset(DONOR_MODE_LABELS[$old['mode_paiement']])) { $errors[] = 'Choisissez un mode de paiement valide.'; }
        if (mb_strlen($old['reference']) > 150) { $errors[] = 'La référence de transaction est trop longue (150 caractères maximum).'; }
    } elseif ($type === 'MATERIEL' && $old['description'] === '') {
        $errors[] = 'Décrivez le don matériel (nature, quantité).';
    }
    if (!$errors) {
        $parts = [];
        if ($type === 'MATERIEL') { $parts[] = $old['description']; }
        if ($projetNom !== '') { $parts[] = 'Projet soutenu : ' . $projetNom; }
        if ($old['message'] !== '') { $parts[] = 'Message : ' . $old['message']; }
        $desc = $parts ? implode("\n", $parts) : ($type === 'FINANCIER' ? 'Don financier' : null);
        try {
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO DON(type_don,montant,description,statut,id_donateur) VALUES(?,?,?,'ENREGISTRE',?)")->execute([$type, $montant, $desc, $donId]);
            $idDon = (int)$pdo->lastInsertId();
            if ($type === 'FINANCIER') {
                $pdo->prepare("INSERT INTO PAIEMENT(montant,mode_paiement,reference_transaction,statut,description,id_don) VALUES(?,?,?,'EN_ATTENTE',?,?)")
                    ->execute([$montant, $old['mode_paiement'], $old['reference'] !== '' ? $old['reference'] : null, 'Paiement déclaré par le donateur', $idDon]);
            }
            $pdo->commit();
            d_flash('Merci ! Votre don #' . $idDon . ' est enregistré. Il sera examiné puis validé par l’équipe de l’ONG.');
            redirect('/donor/donations.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            error_log('[PIGO donor don] ' . $e->getMessage());
            $errors[] = 'Impossible d’enregistrer votre don pour le moment. Réessayez.';
        }
    }
}
d_header('Effectuer un don', 'donations.new', 'Choisissez le type de don : l’ONG le valide puis vous remet un reçu.');
?>
<div class="v-card d-form-card">
  <?php if ($errors): ?><div class="v-alert v-alert-error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
  <form method="post" class="d-form" id="donForm"><?= csrfField() ?>
    <div class="d-types">
      <label class="d-type"><input type="radio" name="type_don" value="FINANCIER" <?= $old['type_don'] === 'FINANCIER' ? 'checked' : '' ?>><span><b>💰 Don financier</b><small>Un montant en FDJ</small></span></label>
      <label class="d-type"><input type="radio" name="type_don" value="MATERIEL" <?= $old['type_don'] === 'MATERIEL' ? 'checked' : '' ?>><span><b>📦 Don matériel</b><small>Vivres, vêtements, matériel…</small></span></label>
    </div>
    <div id="blocFinancier" class="d-grid">
      <label>Montant (FDJ) *<input type="number" name="montant" min="1" max="99999999" step="1" placeholder="Ex. 5000" value="<?= e($old['montant']) ?>"></label>
      <label>Mode de paiement *<select name="mode_paiement"><?php foreach (DONOR_MODE_LABELS as $k => $l): ?><option value="<?= e($k) ?>" <?= $old['mode_paiement'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
      <label class="wide">Référence de la transaction <small>(facultatif — numéro de virement, de mobile money…)</small><input name="reference" maxlength="150" value="<?= e($old['reference']) ?>"></label>
    </div>
    <div id="blocMateriel" class="d-grid" style="display:none">
      <label class="wide">Description du don matériel *<textarea name="description" rows="3" maxlength="600" placeholder="Ex. 10 sacs de riz de 25 kg"><?= e($old['description']) ?></textarea></label>
    </div>
    <div class="d-grid">
      <label class="wide">Projet à soutenir <small>(facultatif)</small><select name="projet"><option value="">— Aucun projet précis —</option><?php foreach ($projets as $p): ?><option value="<?= (int)$p['id_projet'] ?>" <?= $old['projet'] === (string)$p['id_projet'] ? 'selected' : '' ?>><?= e($p['nom_projet']) ?></option><?php endforeach; ?></select></label>
      <label class="wide">Message <small>(facultatif)</small><textarea name="message" rows="2" maxlength="600" placeholder="Un mot pour l’équipe"><?= e($old['message']) ?></textarea></label>
    </div>
    <p class="d-note">ℹ️ Aucun prélèvement n’est effectué sur ce site : vous déclarez votre don, puis l’ONG confirme la réception du paiement.</p>
    <div class="d-submit"><a class="v-btn d-light" href="donations.php">Annuler</a><button class="v-btn" type="submit">Envoyer mon don</button></div>
  </form>
</div>
<script>
(function(){var f=document.getElementById('donForm');function s(){var m=f.type_don.value==='MATERIEL';document.getElementById('blocFinancier').style.display=m?'none':'grid';document.getElementById('blocMateriel').style.display=m?'grid':'none';}
f.querySelectorAll('input[name=type_don]').forEach(function(r){r.addEventListener('change',s)});s();})();
</script>
<?php d_footer();
