<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle delete user
if (isset($_GET['delete_user'])) {
    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = ?");
    $stmt->execute([$_GET['delete_user']]);
    header("Location: admin.php");
    exit;
}

// Handle delete service
if (isset($_GET['delete_service'])) {
    $stmt = $pdo->prepare("DELETE FROM service WHERE id_service = ?");
    $stmt->execute([$_GET['delete_service']]);
    header("Location: admin.php");
    exit;
}

$users = $pdo->query("SELECT * FROM utilisateur ORDER BY date_inscription DESC")->fetchAll();
$services = $pdo->query("SELECT s.*, u.nom, u.prenom FROM service s JOIN utilisateur u ON s.id_utilisateur = u.id_utilisateur ORDER BY s.date_publication DESC")->fetchAll();
$demandes = $pdo->query("SELECT d.*, s.titre, u.nom, u.prenom FROM demande d JOIN service s ON d.id_service = s.id_service JOIN utilisateur u ON d.id_client = u.id_utilisateur ORDER BY d.date_demande DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel — ServiceHub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.07); }
    th { background: linear-gradient(135deg, #6c63ff, #3b82f6); color: white; padding: 1rem; text-align: left; font-size: 0.85rem; }
    td { padding: 0.9rem 1rem; border-bottom: 1px solid #f0f0f0; font-size: 0.88rem; color: #555; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #fafafa; }
    .delete-btn { color: #dc2626; text-decoration: none; font-weight: 600; font-size: 0.82rem; }
    .delete-btn:hover { text-decoration: underline; }
    .tabs { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
    .tab { padding: 0.6rem 1.5rem; border-radius: 50px; background: white; border: 2px solid #6c63ff; color: #6c63ff; cursor: pointer; font-weight: 600; font-size: 0.88rem; text-decoration: none; }
    .tab.active { background: #6c63ff; color: white; }
  </style>
</head>
<body>

<nav class="navbar">
  <a href="admin.php" class="logo">⚡ ServiceHub Admin</a>
  <div class="nav-actions">
    <span style="color:white;opacity:0.8">Welcome, <?= htmlspecialchars($_SESSION['user_nom']) ?></span>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">

  <div class="dashboard-header">
    <h2>Admin Panel 🛡️</h2>
    <p>Manage all users, services and requests.</p>
  </div>

  <div class="stats-row">
    <div class="stat-card">
      <div class="number"><?= count($users) ?></div>
      <div class="label">Total Users</div>
    </div>
    <div class="stat-card">
      <div class="number"><?= count($services) ?></div>
      <div class="label">Total Services</div>
    </div>
    <div class="stat-card">
      <div class="number"><?= count($demandes) ?></div>
      <div class="label">Total Requests</div>
    </div>
  </div>

  <!-- USERS -->
  <h3 class="section-title">All Users</h3>
  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Joined</th>
      <th>Action</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['prenom']) ?> <?= htmlspecialchars($u['nom']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><span class="badge"><?= $u['role'] ?></span></td>
      <td><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
      <td>
        <?php if ($u['id_utilisateur'] != $_SESSION['user_id']): ?>
          <a href="admin.php?delete_user=<?= $u['id_utilisateur'] ?>" class="delete-btn" onclick="return confirm('Delete this user?')">Delete</a>
        <?php else: ?>
          <span style="color:#ccc">You</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>

  <!-- SERVICES -->
  <h3 class="section-title" style="margin-top:2rem">All Services</h3>
  <table>
    <tr>
      <th>Title</th>
      <th>Category</th>
      <th>Price Range</th>
      <th>Provider</th>
      <th>Action</th>
    </tr>
    <?php foreach ($services as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['titre']) ?></td>
      <td><span class="badge"><?= htmlspecialchars($s['categorie']) ?></span></td>
      <td><?= $s['prix_min'] ?> – <?= $s['prix_max'] ?> MAD</td>
      <td><?= htmlspecialchars($s['prenom']) ?> <?= htmlspecialchars($s['nom']) ?></td>
      <td><a href="admin.php?delete_service=<?= $s['id_service'] ?>" class="delete-btn" onclick="return confirm('Delete this service?')">Delete</a></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <!-- REQUESTS -->
  <h3 class="section-title" style="margin-top:2rem">All Requests</h3>
  <table>
    <tr>
      <th>Service</th>
      <th>Client</th>
      <th>Price Offered</th>
      <th>Status</th>
      <th>Date</th>
    </tr>
    <?php foreach ($demandes as $d): ?>
    <tr>
      <td><?= htmlspecialchars($d['titre']) ?></td>
      <td><?= htmlspecialchars($d['prenom']) ?> <?= htmlspecialchars($d['nom']) ?></td>
      <td><?= $d['prix_propose'] ?> MAD</td>
      <td>
        <span class="status status-<?= $d['statut'] === 'en_attente' ? 'pending' : ($d['statut'] === 'accepte' ? 'accepted' : 'refused') ?>">
          <?= ucfirst($d['statut']) ?>
        </span>
      </td>
      <td><?= date('d/m/Y', strtotime($d['date_demande'])) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

</div>
</body>
</html>