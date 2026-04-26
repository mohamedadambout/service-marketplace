<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_nom = $_SESSION['user_nom'];

$stmt = $pdo->prepare("SELECT * FROM service WHERE id_utilisateur = ?");
$stmt->execute([$user_id]);
$mes_services = $stmt->fetchAll();

$stmt2 = $pdo->prepare("SELECT d.*, s.titre FROM demande d JOIN service s ON d.id_service = s.id_service WHERE s.id_utilisateur = ?");
$stmt2->execute([$user_id]);
$demandes_recues = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard — ServiceHub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="dashboard.php" class="logo">⚡ ServiceHub</a>
  <div class="nav-actions">
    <a href="services.php">Browse Services</a>
    <a href="publier_service.php" class="btn btn-white">+ Post Service</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">

  <div class="dashboard-header">
    <h2>Hello, <?= htmlspecialchars($user_nom) ?>! 👋</h2>
    <p>Manage your services and requests from here.</p>
  </div>

  <div class="stats-row">
    <div class="stat-card">
      <div class="number"><?= count($mes_services) ?></div>
      <div class="label">Services Posted</div>
    </div>
    <div class="stat-card">
      <div class="number"><?= count($demandes_recues) ?></div>
      <div class="label">Requests Received</div>
    </div>
  </div>

  <h3 class="section-title">My Services</h3>
  <?php if (empty($mes_services)): ?>
    <div class="card">
      <p>You have not posted any services yet. <a href="publier_service.php">Post your first service!</a></p>
    </div>
  <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($mes_services as $s): ?>
        <div class="card">
          <span class="badge"><?= htmlspecialchars($s['categorie']) ?></span>
          <h4><?= htmlspecialchars($s['titre']) ?></h4>
          <p><?= htmlspecialchars($s['description']) ?></p>
          <div class="price-tag"><?= $s['prix_min'] ?> – <?= $s['prix_max'] ?> MAD</div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h3 class="section-title" style="margin-top:2rem">Requests Received</h3>
  <?php if (empty($demandes_recues)): ?>
    <div class="card"><p>No requests received yet.</p></div>
  <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($demandes_recues as $d): ?>
        <div class="card">
          <h4><?= htmlspecialchars($d['titre']) ?></h4>
          <div class="price-tag"><?= $d['prix_propose'] ?> MAD offered</div>
          <p><?= $d['message'] ?></p>
          <span class="status status-<?= $d['statut'] === 'en_attente' ? 'pending' : ($d['statut'] === 'accepte' ? 'accepted' : 'refused') ?>">
            <?= ucfirst($d['statut']) ?>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
</body>
</html>