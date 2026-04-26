<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $categorie = trim($_POST['categorie']);
    $prix_min = $_POST['prix_min'];
    $prix_max = $_POST['prix_max'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO service (id_utilisateur, titre, description, categorie, prix_min, prix_max) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $titre, $description, $categorie, $prix_min, $prix_max]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post a Service — ServiceHub</title>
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

<div class="form-page" style="min-height:calc(100vh - 65px)">
  <div class="form-container">
    <h2>Post a Service</h2>
    <p class="subtitle">Fill in the details of your service</p>

    <form method="POST">
      <div class="form-group">
        <label>Service Title</label>
        <input type="text" name="titre" placeholder="Ex: Logo Design" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Describe what you offer..." required></textarea>
      </div>
      <div class="form-group">
        <label>Category</label>
        <input type="text" name="categorie" placeholder="Ex: Design, Plumbing, Tutoring..." required>
      </div>
      <div class="form-group">
        <label>Minimum Price (MAD)</label>
        <input type="number" name="prix_min" placeholder="Ex: 500" required>
      </div>
      <div class="form-group">
        <label>Maximum Price (MAD)</label>
        <input type="number" name="prix_max" placeholder="Ex: 2000" required>
      </div>
      <button type="submit" class="form-submit">Post Service</button>
    </form>

    <div class="form-footer">
      <a href="dashboard.php">Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>