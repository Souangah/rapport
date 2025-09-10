
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Rapport de stage</title>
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
							<option value="<?php echo $value['code_employe']; ?>"><?php echo $value['code_employe'].'|'.$value['nom_prenom']; ?></option>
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
						<br><br>

						<center>
							<h2><?php echo $message ; ?></h2>
						</center>
									<div class="row">
										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email2">CODE EMPLOYE</label>
												<input readonly type="text" class="form-control" 
												name="sai_code_employe" placeholder="entrer le code_employe" 
												value="<?php if(!empty($matrcule)) {echo $code_employe;}else {echo $codeId;} ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email2">NOM & PRENOMS</label>
											<input type="text" name="sai_np" class="form-control" id="email2"  placeholder="Enter nom et prenom" value="<?php echo $nom_prenom; ?>">
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email2">TELEPHONE</label>
												<input type="number" min="0" name="sai_telephone" 
												class="form-control" id="email2" 
												placeholder="Enter le telephone" value="<?php echo $telephone; ?>">
											</div>
										</div>

									<div class="col-md-6 col-lg-6">
										<div class="form-group">
											<label for="email2">POSTE</label>
											<input type="text" name="sai_poste"
											 class="form-control" id="email2" 
											 placeholder="Enter le poste" value="<?php echo $poste; ?>" >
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
										
				</form>
			</div>

		</div>
		

	</div>
	
</body>
</html>
