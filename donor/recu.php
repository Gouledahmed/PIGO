<?php
require_once __DIR__ . '/common.php';
$id = (int)($_GET['id'] ?? 0);
$q = $pdo->prepare('SELECT r.numero_recu,r.date_emission,r.montant,r.description,r.id_don FROM RECU r JOIN DON d ON d.id_don=r.id_don WHERE r.id_recu=? AND d.id_donateur=?');
$q->execute([$id, $donId]); $r = $q->fetch(PDO::FETCH_ASSOC);
if (!$r) { http_response_code(404); exit('Reçu introuvable.'); }
?><!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reçu <?= e($r['numero_recu']) ?> — PIGO</title>
<style>body{font-family:"Segoe UI",Arial,sans-serif;background:#eef5f2;margin:0;padding:30px;color:#12302a}.sheet{max-width:720px;margin:auto;background:#fff;border-radius:18px;padding:44px;box-shadow:0 14px 40px rgba(5,80,63,.12);border-top:8px solid #0a9a7a}.head{display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #e3efea;padding-bottom:20px}.brand{display:flex;align-items:center;gap:12px;font-weight:800;font-size:1.5rem;letter-spacing:.06em;color:#053a31}.brand img{width:48px;height:48px;border-radius:14px}h1{font-size:1.1rem;color:#0a9a7a;margin:0;text-transform:uppercase;letter-spacing:.12em}.num{font-size:1.5rem;font-weight:800;margin:26px 0 4px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin:26px 0}.box{background:#f4faf8;border-radius:12px;padding:14px 16px}.box small{display:block;color:#5b746d;margin-bottom:4px}.amount{font-size:2rem;font-weight:800;color:#0a9a7a}.foot{margin-top:34px;color:#5b746d;font-size:.9rem;border-top:1px dashed #cfe3dc;padding-top:18px}.btn{display:inline-block;margin:0 auto 18px;padding:11px 22px;background:#0a9a7a;color:#fff;border:0;border-radius:11px;font:inherit;font-weight:700;cursor:pointer}@media print{body{background:#fff;padding:0}.sheet{box-shadow:none}.noprint{display:none}}</style></head><body>
<div class="noprint" style="text-align:center"><button class="btn" onclick="window.print()">🖨️ Imprimer / enregistrer en PDF</button></div>
<div class="sheet"><div class="head"><div class="brand"><img src="<?= e(BASE_URL) ?>/assets/img/logo-pigo.svg" alt=""> PIGO</div><h1>Reçu de don</h1></div>
<div class="num">N° <?= e($r['numero_recu']) ?></div><div style="color:#5b746d">Émis le <?= e(d_date($r['date_emission'], 'd/m/Y à H:i')) ?></div>
<div class="grid"><div class="box"><small>Donateur</small><strong><?= e($cu['name']) ?></strong><br><span style="color:#5b746d"><?= e($cu['email']) ?></span></div><div class="box"><small>Don concerné</small><strong>#<?= (int)$r['id_don'] ?></strong></div></div>
<div class="box"><small>Montant reçu</small><div class="amount"><?= e(d_money2($r['montant'])) ?></div></div>
<?php if (!empty($r['description'])): ?><p style="margin-top:20px"><strong>Détails :</strong><br><?= nl2br(e($r['description'])) ?></p><?php endif; ?>
<div class="foot">Merci pour votre générosité. Ce reçu atteste de la réception de votre don par l’ONG via la plateforme PIGO.</div></div></body></html>
