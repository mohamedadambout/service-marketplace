<?php
session_start();
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $error = "This email is already registered!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $password, $role]);
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register — ServiceHub</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="form-page">
  <div class="form-container">
    <h2>ServiceHub</h2>
    <p class="subtitle">Create your free account</p>

    <?php if (isset($error)): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="nom" placeholder="Ex: Alami" required>
      </div>
      <div class="form-group">
        <label>First Name</label>
        <input type="text" name="prenom" placeholder="Ex: Youssef" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="you@email.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="mot_de_passe" placeholder="Min. 6 characters" required>
      </div>
      <div class="form-group">
        <label>I want to join as</label>
        <select name="role" required>
          <option value="">-- Select your role --</option>
          <option value="client">Client — I'm looking for services</option>
          <option value="provider">Provider — I offer services</option>
        </select>
      </div>
      <button type="submit" class="form-submit">Create Account</button>
    </form>

    <div class="form-footer">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</div>
</body>
</html>