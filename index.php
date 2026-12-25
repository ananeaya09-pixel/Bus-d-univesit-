<?php
include 'includes/header.php';
$count = fn($sql) => $pdo->query($sql)->fetchColumn();
$stats = [
  ['Étudiants inscrits',     $count("SELECT COUNT(*) FROM etudiants")],
  ['Abonnements actifs',     $count("SELECT COUNT(*) FROM abonnements WHERE statut='Actif' AND date_fin>=CURDATE()")],
  ['Lignes',                 $count("SELECT COUNT(*) FROM lignes")],
  ['Bus disponibles',        $count("SELECT COUNT(*) FROM bus WHERE etat='Disponible'")],
  ['Chauffeurs',             $count("SELECT COUNT(*) FROM chauffeurs")],
  ['Montant encaissé (DH)',  number_format($count("SELECT COALESCE(SUM(montant),0) FROM abonnements WHERE paye=1"),0,',',' ')],
];
// Taux de remplissage par ligne : inscrits actifs / capacité du bus
$lignes = $pdo->query("SELECT l.nom, l.depart, l.heure_aller, b.capacite,
   (SELECT COUNT(*) FROM abonnements a WHERE a.ligne_id=l.id AND a.statut='Actif' AND a.date_fin>=CURDATE()) inscrits
   FROM lignes l JOIN bus b ON b.id=l.bus_id ORDER BY l.heure_aller")->fetchAll();
?>
<h2 class="page-title">Tableau de bord</h2>
<div class="row g-3 mb-4">
<?php foreach ($stats as [$l,$n]): ?>
  <div class="col-6 col-lg-4"><div class="stat"><div class="n"><?= h($n) ?></div><div class="l"><?= h($l) ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="panel">
  <h5 class="mb-3">Remplissage des lignes</h5>
  <?php foreach ($lignes as $r): $p = min(100, round($r['inscrits'] / max(1,$r['capacite']) * 100)); ?>
    <div class="mb-3">
      <div class="d-flex justify-content-between">
        <strong><?= h($r['nom']) ?></strong>
        <span class="text-muted"><?= h($r['depart']) ?> → Campus · <?= h(substr($r['heure_aller'],0,5)) ?></span>
        <span><?= (int)$r['inscrits'] ?> / <?= (int)$r['capacite'] ?> places <?= $p>=100 ? '<span class="badge text-bg-danger">Complet</span>' : '' ?></span>
      </div>
      <div class="progress mt-1"><div class="progress-bar" style="width:<?= $p ?>%"></div></div>
    </div>
  <?php endforeach; if (!$lignes): ?><p class="text-muted">Aucune ligne.</p><?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
