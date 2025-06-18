<?php 
require "models/employe.php";

class employe
{
	public function enregistrement()
	{
		$employe = new employemodels();

		 $matricule ="";
		 $nom_prenom ="" ;
		 $poste ="" ;
		 $telephone ="" ;

		 $codeId = "EMP-". date("dmYHis");
		 
		$ListeEmploye = $employe->ListeEmploye();

		$message ="";

		if(isset($_POST['btn_ajouter']))
		{
			$employe->matricule = $_POST['sai_matricule'];
			$employe->nom_prenom = $_POST['sai_np'];
			$employe->poste = $_POST['sai_poste'];
			$employe->telephone = $_POST['sai_telephone'];
			$sol = $employe->AjouterEmploye();
			if($sol==true){
				$message = "succes";
			}else{

				$message = "echec";
			}
		}

		if(isset($_POST['btn_rechercher']))
		{
			$sol = $employe->RechercherEmploye($_POST['sai_rechercher']);
			if(!empty($sol)){
				$matricule = $sol[0]["matricule"];
				$nom_prenom = $sol[0]["nom_prenom"];
				$poste = $sol[0]["poste"];
				$telephone = $sol[0]["telephone"];
			}else{
				$message ="aucun resultat";
			}
		}

		if(isset($_POST['btn_modifier']))
		{
			$employe->matricule=$_POST['sai_matricule'];
			$employe->nom_prenom=$_POST['sai_np'];
			$employe->poste=$_POST['sai_poste'];
			$employe->telephone=$_POST['sai_telephone'];
			$sol = $employe->ModifierEmploye();
			if($sol==true)
			{
				$message ="succes";
			}else
			{
				$message = "echec";
			}
		}

		if(isset($_POST['btn_supprimer']))
		{
			$employe->matricule=$_POST['sai_matricule'];
			$sol=$employe->SupprimerEmploye();
			if($sol==true){
				$message = "succes";
			}else{
				$message ="echec";
			}
		}

		include "views/employes/enregistrement-employe.php";
	}

	public function Liste()
	{
		$employe = new employemodels();

		$sol = $employe->ListeEmploye();

		include "views/employes/liste_employe.php";
	}

}






 ?>