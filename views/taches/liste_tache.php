
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Liste des Taches</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<?php include "config/content.php"; ?>
</head>
<body>
	<div class="wrapper">

		<?php include "config/dashboard.php"; ?>
		
		<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Liste des Commandes</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="basic-datatables" class="display table table-striped table-hover" >
											<thead>
												<tr>
																							
													<th>Id_Tache</th>
													<th>Libelle</th>
													<th>Description</th>
													<th>Date_Debut</th>
													<th>Date_Fin</th>
													<th>Etat</th>
												</tr>
											</thead>

											<tbody>

												<?php if(!empty($liste)) { foreach ($liste as $key => $value) {
			
												?>
												 <tr>
											 	<td><?php echo $value['id_tache']; ?></td>
											 	<td><?php echo $value['libelle']; ?></td>
											 	<td><?php echo $value['description']; ?></td>
											 	<td><?php echo $value['date_debut']; ?></td>
											 	<td><?php echo $value['date_fin']; ?></td>
											 	<td><?php echo $value['etat']; ?></td>
											 </tr>

												<?php }}  ?>

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</body>
</html>