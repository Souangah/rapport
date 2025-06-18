<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Connexion</title>

<?php include 'config/content.php'; ?>

  <style>
    body, html {
      height: 100%;
      margin: 0;
    }

    .login-container {
      height: 100vh;
    }

    .login-card {
      border-radius: 15px;
      padding: 2rem;
      width: 100%;
      max-width: 400px;
    }

    .form-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c757d;
    }

    .form-control {
      padding-left: 2.5rem;
    }
  </style>
</head>
<body class="bg-light d-flex justify-content-center align-items-center login-container">

  <div class="card shadow login-card">
    <h3 class="text-center mb-4">Connexion</h3>

    <!-- Message d'erreur fictif (à afficher via JS si besoin) -->
    <!-- <div class="alert alert-danger text-center">Identifiants incorrects.</div> -->

    <form method="POST" autocomplete="off">
      <div class="mb-3 position-relative">
        <i class="bi bi-person-fill form-icon"></i>
        <input type="text" name="sai_login" class="form-control" placeholder="Nom d'utilisateur" required>
      </div>

      <div class="mb-3 position-relative">
        <i class="bi bi-lock-fill form-icon"></i>
        <input type="password" name="sai_mdp" class="form-control" placeholder="Mot de passe" required>
      </div>

      <button name="btn_connexion" type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>

    <div class="text-center mt-3">
      <small>Vous n'avez pas de compte ?</small><br />
      <a href="#" class="btn btn-link">Créer un compte</a>
    </div>
  </div>

  
</body>
</html>
