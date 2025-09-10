<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription</title>
  <?php include 'config/content.php'; ?>
</head>
<body class="bg-light">

  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 600px;">
      <h3 class="text-center mb-4">Inscription</h3>
      <form action="" method="POST" enctype="multipart/form-data">
        <div hidden class="mb-3">
          <label for="Nom_prenom" class="form-label">ID*</label>
          <input type="text" class="form-control" id="Nom_prenom" name="sai_id_utilisateur" required value="<?php echo $codeId; ?>">
        </div>
        <div class="mb-3">
          <label for="Nom_prenom" class="form-label">Nom & Pronoms*</label>
          <input type="text" class="form-control" id="Nom_prenom" name="sai_nom_prenom" required>
        </div>
        <div class="mb-3">
          <label for="login" class="form-label">Login*</label>
          <input type="text" class="form-control" id="login" name="sai_login" required>
        </div>
        <div class="mb-3">
          <label for="mdp" class="form-label">Mot de passe*</label>
          <input type="password" class="form-control" id="mdp" name="sai_mdp" required>
        </div>
        <div class="mb-3">
          <label for="telephone" class="form-label">Telephone*</label>
          <input type="number" min="0" class="form-control" id="telephone" name="sai_telephone" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email*</label>
          <input type="email" class="form-control" id="email" name="sai_email" required>
        </div>
        <div class="mb-3">
          <label for="photo" class="form-label">Photo</label>
          <input type="file" class="form-control" id="photo" name="sai_photo" required>
        </div>
        <button name="btn_inscription" type="submit" class="btn btn-primary w-100">S'inscrire</button>
      </form>

      <div class="text-center mt-3">
        <p class="mb-1">Vous avez déjá un compte ?</p>
        <a href="<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/Connexion" class="btn btn-link">Connectez vous</a>
      </div>
    </div>
  </div>

 
</body>
</html>

