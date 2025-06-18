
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
						
							
								<div class="input-group-prepend">
									
								</div>
							<input list="liste-employe" type="text" class="form-control" name="sai_rechercher" placeholder="Search ..." >
							<datalist id="liste-employe">
								<?php if(!empty($ListeEmploye)) { foreach ($ListeEmploye as $key => $value) {
								
								 ?>
							<option value="<?php echo $value['matricule']; ?>"><?php echo $value['matricule'].'|'.$value['nom_prenom']; ?></option>
								<?php }} ?>
								 
							</datalist>
							<br><br>
									<button name="btn_rechercher" class="btn btn-primary">
											<span class="btn-label">
												<i class="fas fa-edit"></i>
												</span>
												Rechercher
										</button><br><br>
							</div>
						
					</div>
						</center>
						<div class="row">
						<div class="col-md-6 col-lg-6">
							<div class="form-group">
								<label for="email2">Id_tache</label>
									<input type="text"  name="sai_tache" class="form-control" id="email2" placeholder="Enter l'id de la tache">
									</div>
							</div>

								<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="email2">Libelle</label>
											<input type="text"  name="sai_libelle" class="form-control" placeholder="Enter le libelle">
										</div>
									</div>

									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="description">Description</label>
											<input type="text"  name="sai_description" class="form-control" placeholder="Decris la tâche">
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="date">Date_Debut</label>
											<input type="date"  name="sai_date_debut" class="form-control" >
										</div>

									</div>
									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label for="date">Date_Fin</label>
											<input type="date"  name="sai_date_fin" class="form-control" >
										</div>
									</div>

									<div class="col-md-6 col-lg-6">
									<div class="form-group">
										<label>Priorite</label>
											<input type="text"  name="sai_priorite" class="form-control">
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
