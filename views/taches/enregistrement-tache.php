
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title> creer une tâche</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<?php include "config/content.php"; ?>
</head>
<body>
	<div class="wrapper">
		<?php include "config/dashboard.php"; ?>

		<div class="main-panel">
			<div class="content">
				
				<form action="" method="POST">
						
					<div class="card-body">

						<center>
									<div class="collapse" id="search-nav">
		
							<?php echo $message; ?>
					</div>
						</center>
						<div class="row">
						<div class=" col-lg-12">
							<div class="form-group">
								<label for="email2">CODE TACHE</label>
									<input readonly type="text"  name="sai_code_tache" class="form-control"
									 value="<?php echo $codeId ?>">
									</div>
							</div>

								<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="email2">EMPLOYES</label>
										<select name="sai_code_utilisateur" class="form-control">
											<option>---Fait un choix---</option>
											<?php if(!empty($Liste_utilisateur)) { foreach ($Liste_utilisateur as $key => $value) {
												
											?>
						<option value="<?php echo $value['code_utilisateur']; ?>">
							<?php echo $value['nom_prenom'] ?></option>
									<?php }}  ?>
										</select>
										</div>
									</div>

									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="email2">LIBELLE</label>
											<input type="text"  name="sai_libelle" class="form-control" placeholder="Enter le libelle">
										</div>
									</div>

									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="description">DESCRIPTION</label>
											<input type="text"  name="sai_description" class="form-control" placeholder="Decris la tâche">
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="date">DATE DEBUT</label>
											<input type="date"  name="sai_date_debut" class="form-control" >
										</div>

									</div>
									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="date">DATE FIN</label>
											<input type="date"  name="sai_date_fin" class="form-control" >
										</div>
									</div>

									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label>Etat</label>
										<select class="form-control" name="sai_etat">
											<option>--- Fait un Choix ---</option>
											<option>En cour</option>
											<option>En attente</option>
											<option>Terminée</option>
										</select>
										</div>
									</div>

										</div>
										</div>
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

										
				</form>
			</div>

		</div>
		
	</div>
	
</body>
</html>
