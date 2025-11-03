<?php
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/inscription.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | Gestion des inscriptions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="../includes/css/bootstrap.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #002147, #003366);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .register-container {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 480px;
    }

    .register-title {
      text-align: center;
      font-size: 26px;
      font-weight: bold;
      color: #002147;
      margin-bottom: 25px;
      position: relative;
    }

    .register-title::after {
      content: '';
      display: block;
      width: 60px;
      height: 3px;
      background-color: #FFD700;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    .form-label {
      font-weight: 600;
      color: #003366;
      margin-bottom: 5px;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 12px;
      font-size: 15px;
      margin-bottom: 20px;
    }

    .btn-register {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background-color: #FFD700;
      color: #003366;
      border: none;
      border-radius: 30px;
      transition: background-color 0.3s ease;
    }

    .btn-register:hover {
      background-color: #e6c200;
    }

    .login-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #003366;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="register-container">
  <div class="register-title">
    Création de compte
  </div>
  <form method="post" action="">
    <label class="form-label">Nom d'utilisateur</label>
    <input type="text" name="nom" placeholder="Ex: isp-user001" class="form-control" required>

    <label class="form-label">Mot de passe</label>
    <input type="password" name="password" placeholder="Entrez un mot de passe sécurisé" class="form-control" required>

    <button type="submit" class="btn-register" name="formconnect">Créer un compte</button>

    <a href="connexion.php" class="login-link">Déjà inscrit ? Se connecter</a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
