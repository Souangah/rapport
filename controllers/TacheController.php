<?php 

require "models/tache.php";

class tache
{
	public function enregistrement()
	{
		$tache = new tachemodels();

		if(isset($_POST['btn_ajouter']))
		{
			$tache->id_tache = $_POST['sai_tache'];
			$tache->libelle = $_POST['sai_libelle'];
			$tache->description = $_POST['sai_description'];
			$tache->date_debut = $_POST['sai_date_debut'];
			$tache->date_fin = $_POST['sai_date_fin'];
			$tache->etat = $_POST['sai_etat'];
			$sol = $tache->AjouterTache();
			if ($sol==true) {
				echo "succes";
			}else{
				echo "echec";
			}
		}


		require "views/taches/enregistrement_tache.php";
	}

	public function Liste()
	{
		$tache = new tachemodels();

		$liste = $tache->ListeTache();

		include "views/taches/liste_tache.php";
	}
}



 ?>