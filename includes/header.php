<?php require_once __DIR__ . '/config.php'; require_login();
$page = basename($_SERVER['PHP_SELF']);
$e = $_GET['e'] ?? '';
function active($cond) { return $cond ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UniBus – Transport universitaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="brand"><i class="bi bi-bus-front-fill"></i> UniBus</div>
    <nav>
      <a class="<?= active($page=='index.php') ?>" href="index.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
      <a class="<?= active($page=='lignes.php') ?>" href="lignes.php"><i class="bi bi-signpost-split"></i> Lignes</a>
      <a class="<?= active($page=='abonnements.php') ?>" href="abonnements.php"><i class="bi bi-ticket-perforated"></i> Abonnements</a>
      <a class="<?= active($e=='etudiants') ?>" href="crud.php?e=etudiants"><i class="bi bi-mortarboard"></i> Étudiants</a>
      <a class="<?= active($e=='bus') ?>" href="crud.php?e=bus"><i class="bi bi-bus-front"></i> Bus</a>
      <a class="<?= active($e=='chauffeurs') ?>" href="crud.php?e=chauffeurs"><i class="bi bi-person-badge"></i> Chauffeurs</a>
    </nav>
    <div class="user">
      <small><?= h($_SESSION['user']['nom']) ?></small>
      <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
  </aside>
  <main class="content">
