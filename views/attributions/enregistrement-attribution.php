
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
						
						<center><?php echo $message; ?></center>
						
						<br><br>

									<div class="row">
										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email2">Employes</label>
						<input list="liste-employe" type="text" class="form-control" 
						name="sai_matricule" placeholder="entrer le nom et prenom" >
						<datalist id="liste-employe">
							<?php if(!empty($ListeEmploye)) { foreach ($ListeEmploye as $key => $value) {
							 ?>
							<option value="<?php echo $value['matricule']; ?>"><?php echo $value['nom_prenom']; ?></option>
							<?php }} ?>
							
						</datalist>
											</div>
										</div>

										<div class="col-md-6 col-lg-6">
											<div class="form-group">
												<label for="email2">Taches</label>
						<input list="liste-tache" type="text" name="sai_tache" 
						class="form-control" placeholder="entrer le libelle">
						<datalist id="liste-tache">
							<?php if(!empty($listeTache)) { foreach ($listeTache as $key => $value) {	
							?>
							<option value="<?php echo $value['id_tache'];?>"><?php echo $value['libelle']; ?></option>
							<?php }}  ?>
						</datalist>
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
										
											</center>
										
				</form>
				<center>
					<table border="1" cellpadding="10" cellspacing="0">
						<tr>
							<th>Matricules</th>
							<th>Taches</th>
							<th>Date</th>
						</tr>

						<?php if(!empty($listeattribution)) { foreach ($listeattribution as $key => $value) {
						
						 ?>
						 <tr>
						 	<td><?php echo $value['matricule']; ?></td>
						 	<td><?php echo $value['id_tache']; ?></td>
						 	<td><?php echo $value['date']; ?></td>
						 </tr>
						<?php }} ?>
					</table>
				</center>
			</div>

		</div>
		

	</div>
	
</body>
</html>
