<?php 
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/authentification.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | IPST-KIN</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #002147, #003366);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .login-container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 450px;
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .login-title {
      text-align: center;
      color: #002147;
      font-size: 26px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .login-subtitle {
      text-align: center;
      font-size: 14px;
      color: #888;
      margin-bottom: 30px;
    }

    .form-label {
      font-weight: 600;
      color: #003366;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
      border: 1px solid #ced4da;
    }

    .btn-login {
      width: 100%;
      padding: 12px;
      border: none;
      background-color: #002147;
      color: white;
      font-weight: 600;
      border-radius: 30px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #0049a8;
    }

    .register-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      font-weight: 500;
      text-decoration: none;
      color: #003366;
    }

    .register-link:hover {
      color: #0055cc;
      text-decoration: underline;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-top: 15px;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-title"><i class="bi bi-person-circle me-2"></i>ISPT-KIN</div>
  <div class="login-subtitle">Espace Admin – Connexion</div>

  <form method="post" action="">
    <div class="mb-3">
      <label class="form-label">Nom d'utilisateur</label>
      <input type="text" name="nom" class="form-control" placeholder="Ex: ISPT025-01" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-control" placeholder="********" required>
    </div>

    <button type="submit" class="btn-login" name="formconnect">
      <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
    </button>

    <a href="inscription.php" class="register-link">
      <i class="bi bi-person-plus"></i> Créer un compte
    </a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
