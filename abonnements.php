<?php
// Inscription des étudiants aux lignes (abonnements)
include 'includes/header.php';
$msg = ''; $edit = null;

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM abonnements WHERE id=?")->execute([(int)$_GET['del']]); $msg = 'Abonnement supprimé.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $etu   = (int)$_POST['etudiant_id'];
    $lig   = (int)$_POST['ligne_id'];
    $duree = max(1, (int)$_POST['duree_mois']);
    $debut = $_POST['date_debut'];
    $fin   = date('Y-m-d', strtotime("$debut +$duree month"));
    $statut= $_POST['statut'];
    $paye  = isset($_POST['paye']) ? 1 : 0;

    $st = $pdo->prepare("SELECT tarif_mensuel FROM lignes WHERE id=?"); $st->execute([$lig]);
    $montant = $st->fetchColumn() * $duree;

    // Règle 1 : pas deux abonnements actifs du même étudiant sur la même ligne
    $st = $pdo->prepare("SELECT COUNT(*) FROM abonnements WHERE id<>? AND etudiant_id=? AND ligne_id=? AND statut='Actif' AND date_fin>=CURDATE()");
    $st->execute([$id, $etu, $lig]);
    $doublon = $st->fetchColumn() > 0;

    // Règle 2 : capacité du bus (nombre d'abonnés actifs <= places)
    $st = $pdo->prepare("SELECT b.capacite FROM lignes l JOIN bus b ON b.id=l.bus_id WHERE l.id=?"); $st->execute([$lig]);
    $capacite = (int)$st->fetchColumn();
    $st = $pdo->prepare("SELECT COUNT(*) FROM abonnements WHERE id<>? AND ligne_id=? AND statut='Actif' AND date_fin>=CURDATE()");
    $st->execute([$id, $lig]);
    $complet = $statut === 'Actif' && $st->fetchColumn() >= $capacite;

    if ($doublon && $statut === 'Actif') {
        $msg = 'Cet étudiant a déjà un abonnement actif sur cette ligne.';
    } elseif ($complet) {
        $msg = 'Ligne complète : le bus n\'a plus de places disponibles.';
    } else {
        $d = [$etu, $lig, $debut, $duree, $fin, $montant, $paye, $statut];
        if ($id) {
            $pdo->prepare("UPDATE abonnements SET etudiant_id=?,ligne_id=?,date_debut=?,duree_mois=?,date_fin=?,montant=?,paye=?,statut=? WHERE id=?")
                ->execute([...$d, $id]);
            $msg = 'Abonnement modifié.';
        } else {
            $pdo->prepare("INSERT INTO abonnements (etudiant_id,ligne_id,date_debut,duree_mois,date_fin,montant,paye,statut) VALUES (?,?,?,?,?,?,?,?)")
                ->execute($d);
            $msg = 'Abonnement enregistré.';
        }
    }
}

if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM abonnements WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch();
}

$etudiants = $pdo->query("SELECT id, CONCAT(nom,' ',prenom,' (',cne,')') nom FROM etudiants ORDER BY nom")->fetchAll();
$lignesL   = $pdo->query("SELECT id, CONCAT(nom,' : ',depart) nom FROM lignes ORDER BY nom")->fetchAll();

function select($name, $rows, $cur) {
    echo "<select name='$name' class='form-select' required>";
    foreach ($rows as $r) echo "<option value='{$r['id']}' ".($cur==$r['id']?'selected':'').">".h($r['nom'])."</option>";
    echo "</select>";
}

$q = trim($_GET['q'] ?? ''); $filtre = $_GET['statut'] ?? '';
$sql = "SELECT a.*, CONCAT(e.nom,' ',e.prenom) etudiant, e.filiere, l.nom ligne, l.depart
  FROM abonnements a JOIN etudiants e ON e.id=a.etudiant_id JOIN lignes l ON l.id=a.ligne_id WHERE 1=1";
$args = [];
if ($q !== '')    { $sql .= " AND (e.nom LIKE ? OR e.prenom LIKE ? OR e.cne LIKE ?)"; array_push($args, "%$q%", "%$q%", "%$q%"); }
if ($filtre !== ''){ $sql .= " AND a.statut=?"; $args[] = $filtre; }
$st = $pdo->prepare($sql." ORDER BY a.id DESC"); $st->execute($args);
$lignes = $st->fetchAll();
$couleur = ['Actif'=>'success','Suspendu'=>'warning','Expiré'=>'secondary'];
?>
<h2 class="page-title">Abonnements</h2>
<?php if ($msg): ?><div class="alert alert-info py-2"><?= h($msg) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" class="panel">
      <h5 class="mb-3"><?= $edit ? 'Modifier l\'abonnement' : 'Nouvel abonnement' ?></h5>
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="mb-3"><label class="form-label">Étudiant</label><?php select('etudiant_id',$etudiants,$edit['etudiant_id']??0) ?></div>
      <div class="mb-3"><label class="form-label">Ligne</label><?php select('ligne_id',$lignesL,$edit['ligne_id']??0) ?></div>
      <div class="mb-3"><label class="form-label">Date de début</label><input type="date" name="date_debut" class="form-control" required value="<?= h($edit['date_debut'] ?? date('Y-m-d')) ?>"></div>
      <div class="mb-3"><label class="form-label">Durée (mois)</label><input type="number" name="duree_mois" min="1" max="12" class="form-control" required value="<?= h($edit['duree_mois'] ?? 9) ?>"></div>
      <div class="mb-3"><label class="form-label">Statut</label>
        <select name="statut" class="form-select"><?php foreach ($couleur as $s => $_): ?>
          <option <?= ($edit['statut']??'Actif')===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="paye" id="paye" <?= !empty($edit['paye']) ? 'checked' : '' ?>>
        <label class="form-check-label" for="paye">Payé</label></div>
      <button class="btn btn-amber"><?= $edit ? 'Enregistrer' : 'Inscrire' ?></button>
      <?php if ($edit): ?><a class="btn btn-light" href="abonnements.php">Annuler</a><?php endif; ?>
    </form>
  </div>
  <div class="col-lg-8">
    <div class="panel">
      <form class="d-flex gap-2 mb-3" method="get">
        <input class="form-control" name="q" placeholder="Nom, prénom ou CNE…" value="<?= h($q) ?>">
        <select name="statut" class="form-select" style="max-width:160px" onchange="this.form.submit()">
          <option value="">Tous</option>
          <?php foreach ($couleur as $s => $_): ?><option <?= $filtre===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-outline-dark">Chercher</button>
      </form>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Étudiant</th><th>Ligne</th><th>Période</th><th>Montant</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($lignes as $r): ?><tr>
          <td><?= h($r['etudiant']) ?><br><small class="text-muted"><?= h($r['filiere']) ?></small></td>
          <td><?= h($r['ligne']) ?><br><small class="text-muted"><?= h($r['depart']) ?></small></td>
          <td><?= h(date('d/m/Y', strtotime($r['date_debut']))) ?><br><small class="text-muted">→ <?= h(date('d/m/Y', strtotime($r['date_fin']))) ?></small></td>
          <td><?= h(number_format($r['montant'],0,',',' ')) ?> DH<br>
              <span class="badge text-bg-<?= $r['paye']?'success':'danger' ?>"><?= $r['paye']?'Payé':'Impayé' ?></span></td>
          <td><span class="badge text-bg-<?= $couleur[$r['statut']] ?>"><?= h($r['statut']) ?></span></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="abonnements.php?edit=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a>
            <a class="btn btn-sm btn-outline-danger" href="abonnements.php?del=<?= $r['id'] ?>" onclick="return confirm('Supprimer cet abonnement ?')"><i class="bi bi-trash"></i></a>
          </td></tr>
        <?php endforeach; if (!$lignes): ?><tr><td colspan="6" class="text-muted">Aucun abonnement.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
