
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Liste des employes</title>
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
									<h4 class="card-title">Liste des produits</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="basic-datatables" class="display table table-striped table-hover" >
											<thead>
												<tr>
													<th>code employe</th>
													<th>Nom_Prenom</th>
													<th>Poste</th>
													<th>Telophone</th>
												</tr>
											</thead>
											<tbody>
												
											<?php if(!empty($sol)) { foreach ($sol as $key => $value) {
												
											?>
											<tr>
												<td><?php echo $value['code_employe']; ?></td>
												<td><?php echo $value['nom_prenom']; ?></td>
												<td><?php echo $value['poste']; ?></td>
												<td><?php echo $value['telephone']; ?></td>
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