<?php
// Page visiteur : lignes, horaires, tarifs et places restantes (sans connexion)
require_once 'includes/config.php';
$lignes = $pdo->query("SELECT l.nom, l.depart, l.arrivee, l.heure_aller, l.heure_retour, l.tarif_mensuel, b.capacite,
   (SELECT COUNT(*) FROM abonnements a WHERE a.ligne_id=l.id AND a.statut='Actif' AND a.date_fin>=CURDATE()) inscrits
   FROM lignes l JOIN bus b ON b.id=l.bus_id ORDER BY l.heure_aller")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lignes et horaires – UniBus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet"></head>
<body><div class="public-wrap">
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold mb-0"><i class="bi bi-bus-front-fill" style="color:var(--amber)"></i> UniBus – Lignes et horaires</h2>
  <a class="btn btn-amber" href="login.php">Connexion</a>
</div>
<div class="panel"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Ligne</th><th>Trajet</th><th>Aller</th><th>Retour</th><th>Tarif / mois</th><th>Places restantes</th></tr></thead>
  <tbody>
  <?php foreach ($lignes as $r): $reste = max(0, $r['capacite'] - $r['inscrits']); ?>
    <tr><td><strong><?= h($r['nom']) ?></strong></td><td><?= h($r['depart']) ?> → <?= h($r['arrivee']) ?></td>
    <td><?= h(substr($r['heure_aller'],0,5)) ?></td><td><?= h(substr($r['heure_retour'],0,5)) ?></td>
    <td><?= h(number_format($r['tarif_mensuel'],0,',',' ')) ?> DH</td>
    <td><?= $reste > 0 ? "<span class='badge text-bg-success'>$reste</span>" : "<span class='badge text-bg-danger'>Complet</span>" ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
</div></body></html>
