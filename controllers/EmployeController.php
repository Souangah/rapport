<?php 
require "models/employe.php";

class employe
{
	public function enregistrement()
	{
		$employe = new employemodels();

		 $code_employe ="";
		 $nom_prenom ="" ;
		 $poste ="" ;
		 $telephone ="" ;

		 $codeId = "EMP-". date("dmYHis");
		 
		$ListeEmploye = $employe->ListeEmploye();

		$message ="";

		if(isset($_POST['btn_ajouter']))
		{
			$employe->code_employe = $_POST['sai_code_employe'];
			$employe->nom_prenom = $_POST['sai_np'];
			$employe->poste = $_POST['sai_poste'];
			$employe->telephone = $_POST['sai_telephone'];
			$sol = $employe->AjouterEmploye();
			if($sol==true){
				$message = "<p style='color:green'>succes</p>";
			}else{

				$message = "<p style='color: red'>echec</p>";
			}

			$role = "Membre";
			$etat = "Actif";
			$statut = "Déconnecté";
			$login = "1234";
			$mdp = "1234";

			$employe->code_utilisateur = $_POST['sai_code_employe'];
			$employe->nom_prenom = $_POST['sai_np'];
			$employe->login = $login;
			$employe->mdp = $mdp;
			$employe->telephone = $_POST['sai_telephone'];
			$employe->poste = $_POST['sai_poste'];
			$employe->role = $role;
			$employe->etat = $etat;
			$employe->statut = $statut;
			$sol = $employe->CreerUtilisateur();

		}

		if(isset($_POST['btn_rechercher']))
		{
			$sol = $employe->RechercherEmploye($_POST['sai_rechercher']);
			if(!empty($sol)){
				$code_employe = $sol[0]["code_employe"];
				$nom_prenom = $sol[0]["nom_prenom"];
				$poste = $sol[0]["poste"];
				$telephone = $sol[0]["telephone"];
			}else{
				$message ="aucun resultat";
			}
		}

		if(isset($_POST['btn_modifier']))
		{
			$employe->code_employe=$_POST['sai_code_employe'];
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
			$employe->code_employe=$_POST['sai_code_employe'];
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