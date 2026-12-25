<?php
// CRUD générique : étudiants, bus, chauffeurs
include 'includes/header.php';

$entites = [
  'etudiants' => ['titre'=>'Étudiants', 'champs'=>[
      'cne'=>['CNE / Massar','text'], 'nom'=>['Nom','text'], 'prenom'=>['Prénom','text'],
      'filiere'=>['Filière','text'], 'telephone'=>['Téléphone','text'], 'email'=>['Email','email']]],
  'bus' => ['titre'=>'Bus', 'champs'=>[
      'matricule'=>['Matricule','text'], 'marque'=>['Marque','text'], 'capacite'=>['Capacité (places)','number'],
      'etat'=>['État','select',['Disponible','En panne']]]],
  'chauffeurs' => ['titre'=>'Chauffeurs', 'champs'=>[
      'nom'=>['Nom','text'], 'prenom'=>['Prénom','text'], 'telephone'=>['Téléphone','text'],
      'num_permis'=>['N° permis','text'], 'disponible'=>['Disponible','bool']]],
];

$e = $_GET['e'] ?? 'etudiants';
if (!isset($entites[$e])) { $e = 'etudiants'; }   // liste blanche : évite l'injection SQL
$cfg = $entites[$e]; $champs = $cfg['champs']; $noms = array_keys($champs);
$msg = ''; $edit = null;

if (isset($_GET['del'])) {
    try { $pdo->prepare("DELETE FROM $e WHERE id=?")->execute([(int)$_GET['del']]); $msg = 'Élément supprimé.'; }
    catch (PDOException $ex) { $msg = 'Suppression impossible : cet élément est utilisé (ex. bus ou chauffeur affecté à une ligne).'; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vals = [];
    foreach ($noms as $n) {
        $vals[$n] = $champs[$n][1] === 'bool' ? (isset($_POST[$n]) ? 1 : 0) : trim($_POST[$n] ?? '');
        if ($vals[$n] === '' && $n === 'email') $vals[$n] = null;
    }
    try {
        if (!empty($_POST['id'])) {
            $set = implode(',', array_map(fn($n)=>"$n=?", $noms));
            $pdo->prepare("UPDATE $e SET $set WHERE id=?")->execute([...array_values($vals), (int)$_POST['id']]);
            $msg = 'Modification enregistrée.';
        } else {
            $ph = implode(',', array_fill(0, count($noms), '?'));
            $pdo->prepare("INSERT INTO $e (".implode(',', $noms).") VALUES ($ph)")->execute(array_values($vals));
            $msg = 'Ajout effectué.';
        }
    } catch (PDOException $ex) { $msg = 'Erreur : donnée en double ou invalide.'; }
}

if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM $e WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch();
}

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $where = implode(' OR ', array_map(fn($n)=>"$n LIKE ?", $noms));
    $st = $pdo->prepare("SELECT * FROM $e WHERE $where ORDER BY id DESC");
    $st->execute(array_fill(0, count($noms), "%$q%"));
} else { $st = $pdo->query("SELECT * FROM $e ORDER BY id DESC"); }
$lignes = $st->fetchAll();
?>
<h2 class="page-title"><?= h($cfg['titre']) ?></h2>
<?php if ($msg): ?><div class="alert alert-info py-2"><?= h($msg) ?></div><?php endif; ?>

<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" class="panel">
      <h5 class="mb-3"><?= $edit ? 'Modifier' : 'Ajouter' ?></h5>
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <?php foreach ($champs as $n => $c): $v = $edit[$n] ?? ''; ?>
        <div class="mb-3">
          <?php if ($c[1] === 'bool'): ?>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="<?= $n ?>" id="<?= $n ?>" <?= (!$edit || $v) ? 'checked' : '' ?>>
            <label class="form-check-label" for="<?= $n ?>"><?= h($c[0]) ?></label></div>
          <?php elseif ($c[1] === 'select'): ?>
            <label class="form-label"><?= h($c[0]) ?></label>
            <select name="<?= $n ?>" class="form-select"><?php foreach ($c[2] as $o): ?>
              <option <?= $v === $o ? 'selected' : '' ?>><?= h($o) ?></option><?php endforeach; ?></select>
          <?php else: ?>
            <label class="form-label"><?= h($c[0]) ?></label>
            <input class="form-control" type="<?= $c[1] ?>" <?= $c[1]==='number' ? 'step="any" min="1"' : '' ?>
              name="<?= $n ?>" value="<?= h($v) ?>" <?= $n !== 'email' ? 'required' : '' ?>>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-amber"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
      <?php if ($edit): ?><a class="btn btn-light" href="crud.php?e=<?= $e ?>">Annuler</a><?php endif; ?>
    </form>
  </div>
  <div class="col-lg-8">
    <div class="panel">
      <form class="d-flex gap-2 mb-3" method="get">
        <input type="hidden" name="e" value="<?= $e ?>">
        <input class="form-control" name="q" placeholder="Rechercher…" value="<?= h($q) ?>">
        <button class="btn btn-outline-dark">Chercher</button>
      </form>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><?php foreach ($champs as $c): ?><th><?= h($c[0]) ?></th><?php endforeach; ?><th></th></tr></thead>
        <tbody>
        <?php foreach ($lignes as $r): ?><tr>
          <?php foreach ($champs as $n => $c): ?><td><?= $c[1]==='bool' ? ($r[$n] ? 'Oui' : 'Non') : h($r[$n]) ?></td><?php endforeach; ?>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="crud.php?e=<?= $e ?>&edit=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a>
            <a class="btn btn-sm btn-outline-danger" href="crud.php?e=<?= $e ?>&del=<?= $r['id'] ?>" onclick="return confirm('Supprimer cet élément ?')"><i class="bi bi-trash"></i></a>
          </td></tr>
        <?php endforeach; if (!$lignes): ?><tr><td colspan="<?= count($champs)+1 ?>" class="text-muted">Aucun résultat.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
