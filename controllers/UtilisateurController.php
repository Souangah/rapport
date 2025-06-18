<?php
session_start(); 

require "models/utilisateur.php";

class utilisateur
{


	public function dashboard(){


   include "views/utilisateurs/tableau-bord.php";
	}


	public function enregistrement()
	{
		$utilisateur = new utilisateurmodels();

		$codeId = "USER-". date("dmYHis");

		$Liste = $utilisateur->ListeUtilisateur();

		$message ="";
		$id_utilisateur = "";
		$nom_prenom = "";
        $login= "";
        $mdp= "";
        $email= "";
        $telephone= "";

		if(isset($_POST['btn_ajouter']))
		{
			$solt = $utilisateur->RechercherUtilisateur($_POST['sai_id_utilisateur']);
			if(empty($solt)){

			if(!empty($_FILES['sai_photo']))
			{
				$utilisateur->photo = file_get_contents($_FILES['sai_photo']["tmp_name"]);
				$utilisateur->type = $_FILES['sai_photo']["type"];
			}else{
				$utilisateur->photo = "";
				$utilisateur->type = "";
			}

			$role = "Admin";
			$etat = "actif";
			$utilisateur->id_utilisateur = $_POST['sai_id_utilisateur'];
			$utilisateur->nom_prenom = $_POST['sai_nom_prenom'];
			$utilisateur->login = $_POST['sai_login'];
			$utilisateur->mdp = $_POST['sai_mdp'];
			$utilisateur->telephone = $_POST['sai_telephone'];
			$utilisateur->email = $_POST['sai_email'];
			$utilisateur->role = $role;
			$utilisateur->etat = $etat;
			$sol = $utilisateur->AjouterUtilisateur();
			if($sol==true){
				$message ="succes";
			}else{
				$message = "echec";
			}
		}else{
			$message = "Cet utilisateur existe deja";

		}
}

		if(isset($_POST['btn_rechercher']))
	{
		$sol = $utilisateur->RechercherUtilisateur($_POST['sai_rechercher']);
		if(!empty($sol)){
		$id_utilisateur = $sol[0]["id_utilisateur"];
        $nom_prenom = $sol[0]["nom_prenom"];
        $login= $sol[0]["login"];
        $mdp= $sol[0]["mdp"];
        $email= $sol[0]["email"];
        $telephone= $sol[0]["telephone"];
        $role= $sol[0]["role"];
        $photo= $sol[0]["photo"];
        $type= $sol[0]["type"];
        $etat= $sol[0]["etat"];
     }
     else{
        echo "aucun resultat";
     }

	}

	if(isset($_POST['btn_modifier']))
		{
			$solt = $utilisateur->RechercherUtilisateur($_POST['sai_id_utilisateur']);

			if(!empty($_POST['sai_photo']['name']))
			{
				$utilisateur->photo = file_get_contents($_POST['sai_photo']['tmp_name']);
				$utilisateur->type = $_POST['sai_photo']['type'];
			}else
			{
				$utilisateur->photo = $solt[0]["photo"];
				$utilisateur->type = $solt[0]["type"];
			}

			$utilisateur->id_utilisateur = $_POST['sai_id_utilisateur'];
			$utilisateur->nom_prenom = $_POST['sai_nom_prenom'];
			$utilisateur->telephone = $_POST['sai_telephone'];
			$utilisateur->email = $_POST['sai_email'];
			$utilisateur->login = $_POST['sai_login'];
			$utilisateur->mdp = $_POST['sai_mdp'];
			$utilisateur->role = $_POST['sai_role'];
			$utilisateur->etat = $_POST['sai_etat'];
			$sol = $utilisateur->ModifierUtilisateur();
			if($sol==true){

				$message = "<p style='color: green'>succes</p>";
			}else{
				$message = "<p style='color: red'>succes</p>";
			}

		}

		if(isset($_POST['btn_supprimer']))
		{
			$sol = $utilisateur->SupprimerUtilisateur();
			if($sol==true)
			{
					$message = "<p style='color: green'>succes</p>";
			}else{
				$message = "<p style='color: red'>echec</p>";
			
			}
		}


		include "views/utilisateurs/enregistrement_utilisateur.php";
	}

	

	public function inscription()
	{
		$utilisateur = new utilisateurmodels();

		$codeId = "USER-". date("dmYHis");

		if(isset($_POST['btn_inscription']))
		{
			if(!empty($_FILES['sai_photo']))
			{
				$photo = file_get_contents($_FILES['sai_photo']["tmp_name"]);
				$type = $_FILES['sai_photo']["type"];
			}else{
				$photo = "";
				$type = "";
			}

			$role = "Membre";
			$etat = "Actif";
			$utilisateur->id_utilisateur = $_POST['sai_id_utilisateur'];
			$utilisateur->nom_prenom = $_POST['sai_nom_prenom'];
			$utilisateur->login = $_POST['sai_login'];
			$utilisateur->mdp = $_POST['sai_mdp'];
			$utilisateur->telephone = $_POST['sai_telephone'];
			$utilisateur->email = $_POST['sai_email'];
			$utilisateur->photo = $photo;
			$utilisateur->type = $type;
			$utilisateur->role = $role;
			$utilisateur->etat = $etat;
			$sol = $utilisateur->inscription();
			if($sol==true){
				$message= "succes";
			}else{
				$message ="echec";
			}
		}

		include "views/utilisateurs/inscription.php";
	}

	public function connexion()
	{


		$utilisateur = new utilisateurmodels();

		$message ="";

		if(isset($_POST['btn_connexion']))
		{

			$utilisateur->login = $_POST['sai_login'];
			$utilisateur->mdp = $_POST['sai_mdp'];
			$sol = $utilisateur->connexion();

			if(!empty($sol)){
				$_SESSION['id_utilisateur'] = $sol[0]["id_utilisateur"];
				$_SESSION['nom_prenom'] = $sol[0]["nom_prenom"];
				$_SESSION['login'] = $sol[0]["login"];
				$_SESSION['mdp'] = $sol[0]["mdp"];
				$_SESSION['email'] = $sol[0]["email"];
				$_SESSION['telephone'] = $sol[0]["telephone"];
				$_SESSION['role'] = $sol[0]["role"];
				$_SESSION['photo'] = $sol[0]["photo"];
				$_SESSION['type'] = $sol[0]["type"];


	// redirection
				header("location:http://localhost/rapport/utilisateur/dashboard");
			}else{
				$message = "<p style='color: red'>login et mot de pass incorrect</p>";
			}


		}

		include "views/utilisateurs/connexion.php";
	}

	public function Liste()
	{
		$utilisateur = new utilisateurmodels();
		$ListeUtilisateur = $utilisateur->ListeUtilisateur();

		include "views/utilisateurs/liste_utilisateur.php";
	}

}



 ?>