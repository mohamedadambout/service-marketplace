<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_service = $_GET['id'];
$stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom FROM service s JOIN utilisateur u ON s.id_utilisateur = u.id_utilisateur WHERE s.id_service = ?");
$stmt->execute([$id_service]);
$service = $stmt->fetch();

if (!$service) die("Service not found!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prix_propose = $_POST['prix_propose'];
    $message = trim($_POST['message']);
    $id_client = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO demande (id_service, id_client, prix_propose, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_service, $id_client, $prix_propose, $message]);
    $success = "Request sent successfully! 🎉";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($service['titre']) ?> — ServiceHub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="dashboard.php" class="logo">⚡ ServiceHub</a>
  <div class="nav-actions">
    <a href="services.php">Browse Services</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="card" style="margin-top:2rem">
    <span class="badge"><?= htmlspecialchars($service['categorie']) ?></span>
    <h2 style="margin:0.5rem 0"><?= htmlspecialchars($service['titre']) ?></h2>
    <p style="color:#555;margin-bottom:1rem"><?= htmlspecialchars($service['description']) ?></p>
    <div class="price-tag" style="font-size:1.3rem"><?= $service['prix_min'] ?> – <?= $service['prix_max'] ?> MAD</div>
    <p style="font-size:0.85rem;color:#999;margin-top:0.5rem">
      Posted by <?= htmlspecialchars($service['prenom']) ?> <?= htmlspecialchars($service['nom']) ?>
    </p>
  </div>

  <?php if ($service['id_utilisateur'] != $_SESSION['user_id']): ?>
    <div class="form-container" style="max-width:100%;margin-top:1.5rem">
      <h2>Send a Request</h2>
      <p class="subtitle">Propose your price within the range</p>

      <?php if (isset($success)): ?>
        <div class="success"><?= $success ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Your Price (<?= $service['prix_min'] ?> – <?= $service['prix_max'] ?> MAD)</label>
          <input type="number" name="prix_propose"
            min="<?= $service['prix_min'] ?>"
            max="<?= $service['prix_max'] ?>"
            placeholder="Enter your price" required>
        </div>
        <div class="form-group">
          <label>Message</label>
          <textarea name="message" rows="3" placeholder="Introduce yourself..."></textarea>
        </div>
        <button type="submit" class="form-submit">Send Request</button>
      </form>
    </div>
  <?php else: ?>
    <div class="card" style="margin-top:1rem;text-align:center;color:#888">
      This is your own service.
    </div>
  <?php endif; ?>

  <div style="text-align:center;margin:1.5rem 0">
    <a href="services.php" class="btn btn-primary">Back to Services</a>
  </div>
</div>

</body>
</html>