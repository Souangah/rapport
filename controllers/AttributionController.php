<?php 

require "models/attribution.php";

class attribution
{
	public function enregistrement()
	{
		$attribution = new attributionmodels();
		$employe = new employemodels();
		$ListeEmploye = $attribution->ListeEmploye();
		$listeTache = $attribution->ListeTache();
		$listeattribution = $attribution->ListeAtribution();

		$message ="";
		
		if(isset($_POST['btn_ajouter'])){

			// verification de l'existance de l'employe
			$soltemploye = $attribution->RechercherEmploye($_POST['sai_matricule']);
			if(!empty($soltemploye)){

				// verification de l'existance de la tache

				$soltache = $attribution->RechercherTache($_POST['sai_tache']);
				if(!empty($soltache)){

			$date=date("Y-m-d");

			$attribution->matricule = $_POST['sai_matricule'];
			$attribution->id_tache = $_POST['sai_tache'];
			$attribution->date = $date;
			$sol = $attribution->AttributionTache();
			if($sol==true){
				$message = "succes";
			}else{
				$message = "echec";
			}
		}else{
			$message = "tache inexistant";
		}
		}else{
			$message = "employe inexistant";
		}

		}

		require 'views/attributions/enregistrement-attribution.php';
	}
}



 ?>