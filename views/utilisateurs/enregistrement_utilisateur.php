
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Enregistrer un utilisateur</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
<?php include "config/content.php"; ?>
</head>
<body>
	<div class="wrapper sidebar_minimize">

	<?php include "config/dashboard.php"; ?>

		<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					
					<form action="" method="POST" enctype="multipart/form-data">
						<div class="row">
						<div class="col-md-12">
							
							<center>
								
									<div class="col-md-6 col-lg-6">
								<input list="liste-utilisateur" class="form-control" name="sai_rechercher">

								<datalist id="liste-utilisateur">

									<?php if(!empty($Liste)) {
										foreach ($Liste as $key => $value) {
										
										?>

									<option value="<?php echo $value['code_utilisateur'];?>"><?php echo $value['nom_prenom']; ?>

									<?php }}  ?>
								</datalist>


								<br><br>

										<button name="btn_rechercher" class="btn btn-primary">
											<span class="btn-label">
												<i class="fas fa-edit"></i>
												</span>
												Rechercher
										</button><br><br>

											<?php if(!empty($photo)){  ?>
									<div class="avatar avatar-online">
										<img src="data:<?php echo $type; ?>;base64,<?php echo base64_encode($photo); ?>" class="avatar-img rounded-circle">
									</div>
							   <?php } ?>

								</div>

							</center>
								
								<center>

									<h1><?php echo $message; ?></h1>

											<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<input type="file" name="sai_photo" class="form-control-file" id="photo">
											</div>
											</div>

										</center>

									<div class="row">

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="id_utilisateur">ID</label>
												<input readonly  type="text" name="sai_code_utilisateur" class="form-control" value="<?php if(!empty($code_utilisateur)) { echo $code_utilisateur; }else{ echo $codeId ;} ?>" >
											</div>
										</div>
					
										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="Nom_prenom">Nom & prenoms</label>
												<input type="text" name="sai_nom_prenom" class="form-control" id="Nom_prenom" placeholder="Enter le Nom_prenom" value="<?php echo $nom_prenom; ?>">
											</div>
										</div>

											<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="telephone">Telephone</label>
												<input type="number" name="sai_telephone" min="0" class="form-control" id="telephone" placeholder="Enter le telephone" value="<?php echo $telephone; ?>">
											</div>
										</div>

											<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email">Email</label>
											<input type="text" name="sai_email" class="form-control" id="email" placeholder="Enter votre email" value="<?php echo $email; ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="login">Login</label>
											<input type="text" name="sai_login" class="form-control" id="login" placeholder="Enter votre login" value="<?php echo $login; ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="mdp">Mot de passe</label>
												<input type="Password" name="sai_mdp" class="form-control" id="mdp" placeholder="Enter votre mot de pass" value="<?php echo $mdp; ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="role">POSTE</label>
												<input type="text" name="sai_poste" class="form-control" placeholder="saisir le poste" value="<?php echo $poste; ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="role">ROLE</label>
												<select name="sai_role" class="form-control" >
													<?php if(!empty($role)) { ?>
														<option value="<?php echo $role; ?>"><?php echo $role; ?></option>
														<?php } ?>
													<option value="">~~~ Selectionner l'etat ~~~</option>
													<option>Superviseur</option>
													<option>Membre</option>
												</select>
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="login">ETAT</label>
												<select name="sai_etat" class="form-control" >
													<?php if(!empty($etat)) { ?>
													<option value="<?php echo $etat; ?>"><?php echo $etat; ?></option>
													<?php } ?>
													<option value="">~~~ Selectionner l'etat ~~~</option>
													<option>Actif</option>
													<option>Inatif</option>
												</select>
											</div>
										</div>											

										</div>
										<br>
										<br>

								<center>
												<button name="btn_ajouter" class="btn btn-primary">
											<span class="btn-label">
												<i class="fas fa-edit"></i>
											</span>
											Ajouter
										</button>

										<button name="btn_modifier" class="btn btn-primary">
											<span class="btn-label">
												<i class="fas fa-edit"></i>
											</span>
											Modifier
										</button>

										<button name="btn_supprimer" class="btn btn-primary">
											<span class="btn-label">
												<i class="fa fa-archive"></i>
											</span>
											Supprimer
										</button>
											</center>


						</div>
					</div>

					</form>
				</div>
			</div>
			
		</div>
		
		
	</div>
	
</body>
</html>