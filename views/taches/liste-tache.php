<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Liste des Tâches</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<?php include "config/content.php"; ?>
	<style>
		/* Amélioration du style général */
		body {
			font-family: 'Roboto', sans-serif;
			background-color: #f4f6f9;
		}

		.card {
			border-radius: 10px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			border: none;
			overflow: hidden;
		}

		.card-header {
			background: linear-gradient(90deg, #007bff, #00c4ff);
			color: white;
			padding: 15px 20px;
			border-radius: 10px 10px 0 0;
		}

		.card-title {
			margin: 0;
			font-size: 1.5rem;
			font-weight: 500;
		}

		.table-responsive {
			padding: 20px;
		}

		/* Style du tableau */
		.table {
			border-collapse: separate;
			border-spacing: 0;
			width: 100%;
			background-color: #fff;
			border-radius: 8px;
			overflow: hidden;
		}

		.table thead th {
			background-color: #f8f9fa;
			color: #333;
			font-weight: 600;
			padding: 15px;
			border-bottom: 2px solid #dee2e6;
			text-transform: uppercase;
			font-size: 0.9rem;
		}

		.table tbody tr {
			transition: background-color 0.2s ease;
		}

		.table tbody tr:hover {
			background-color: #f1f3f5;
		}

		.table td {
			padding: 12px 15px;
			vertical-align: middle;
			border-bottom: 1px solid #dee2e6;
			font-size: 0.95rem;
			color: #444;
		}

		/* Style pour l'état "En attente" */
		.table td[style*="color: orange"] {
			font-weight: 500;
		}

		/* Style du bouton Valider */
		.btn-success {
			background-color: #28a745;
			border: none;
			border-radius: 5px;
			padding: 8px 15px;
			font-size: 0.9rem;
			font-weight: 500;
			transition: all 0.3s ease;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
		}

		.btn-success:hover {
			background-color: #218838;
			transform: translateY(-1px);
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
		}

		.btn-success:active {
			transform: translateY(0);
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
		}

		/* Responsive */
		@media (max-width: 768px) {
			.table thead th,
			.table td {
				font-size: 0.85rem;
				padding: 10px;
			}

			.btn-success {
				padding: 6px 12px;
				font-size: 0.85rem;
			}
		}
	</style>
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
									<h4 class="card-title">Liste des taches en attente</h4>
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
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php if(!empty($liste)) { foreach ($liste as $key => $value) { 
													?>
													<tr>
														<td><?php echo $value['code_tache']; ?></td>
														<td><?php echo $value['libelle']; ?></td>
														<td><?php echo $value['description']; ?></td>
														<td><?php echo $value['date_debut']; ?></td>
														<td><?php echo $value['date_fin']; ?></td>
														<td style="color: orange;"><?php echo $value['etat']; ?></td>
														<td>
															<?php if ($value['etat'] == 'En attente') { ?>
																<form action="" method="POST">
																	<input type="hidden" name="code_tache" value="<?php echo $value['code_tache']; ?>">
																	<button type="submit" name="btn_valider" class="btn btn-success btn-sm">Valider</button>
																</form>
															<?php } ?>
														</td>
													</tr>
												<?php }} ?>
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