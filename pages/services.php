<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT s.*, u.nom, u.prenom FROM service s JOIN utilisateur u ON s.id_utilisateur = u.id_utilisateur");
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Browse Services</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <div class="dashboard">
    <h2>Available Services</h2>
    <a href="dashboard.php">Back to Dashboard</a>

    <?php if (empty($services)): ?>
      <p>No services available yet.</p>
    <?php else: ?>
      <?php foreach ($services as $s): ?>
        <div class="card">
          <h4><?= htmlspecialchars($s['titre']) ?></h4>
          <p><?= htmlspecialchars($s['description']) ?></p>
          <p>Category: <?= htmlspecialchars($s['categorie']) ?></p>
          <p>Price: <?= $s['prix_min'] ?> - <?= $s['prix_max'] ?> MAD</p>
          <p>Posted by: <?= htmlspecialchars($s['prenom']) ?> <?= htmlspecialchars($s['nom']) ?></p>
          <a href="detail_service.php?id=<?= $s['id_service'] ?>">View Details</a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>