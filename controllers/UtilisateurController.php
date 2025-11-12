<?php
session_start(); 

require "models/utilisateur.php";

class utilisateur
{


    // Méthode pour la page de déconnexion
    public function deconnexion()
    {
    	$utilisateur = new utilisateurmodels();
    	$utilisateur->code_utilisateur = $_SESSION['code_utilisateur']; // Récupérez le code utilisateur depuis la session
    	$resultat = $utilisateur->Deconnexion(); // Appelez la méthode Deconnexion du modèle
    

        // Démarrer la session si pas déjà active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

      

        // Supprimer toutes les variables de session
        $_SESSION = [];

        // Supprimer le cookie de session (sécurité)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Détruire la session
        session_destroy();

        // Redirection vers la page de connexion
              ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/connexion');</script>";
            <?php
    }



	public function dashboard(){


		if (!isset($_SESSION['code_utilisateur'])) {


                ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
            
        }

        $utilisateur = new utilisateurmodels();

        $NbreTacheAttente = $utilisateur->NombreTacheEnAttente($_SESSION['code_utilisateur']);
        $NbreTacheEnCours = $utilisateur->NombreTacheEncours($_SESSION['code_utilisateur']);
        $NbreTacheTerminer = $utilisateur->NombreTacheTerminer($_SESSION['code_utilisateur']);


   include "views/utilisateurs/tableau-bord.php";
	}


	public function enregistrement()
	{
		if (!isset($_SESSION['code_utilisateur'])) {


                ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php

            
        }

		$utilisateur = new utilisateurmodels();

		$codeId = "USER-". date("dmYHis");

		$Liste = $utilisateur->ListeUtilisateur();

		$message ="";
		$code_utilisateur = "";
		$nom_prenom = "";
      $login= "";
      $mdp= "";
      $email= "";
      $telephone= "";
      $poste="";

		if(isset($_POST['btn_ajouter']))
		{
			$solt = $utilisateur->RechercherUtilisateur($_POST['sai_code_utilisateur']);
			if(empty($solt)){

			if(!empty($_FILES['sai_photo']))
			{
				$utilisateur->photo = file_get_contents($_FILES['sai_photo']["tmp_name"]);
				$utilisateur->type = $_FILES['sai_photo']["type"];
			}else{
				$utilisateur->photo = "";
				$utilisateur->type = "";
			}

			$utilisateur->code_utilisateur = $_POST['sai_code_utilisateur'];
			$utilisateur->nom_prenom = $_POST['sai_nom_prenom'];
			$utilisateur->login = $_POST['sai_login'];
			$utilisateur->mdp = $_POST['sai_mdp'];
			$utilisateur->telephone = $_POST['sai_telephone'];
			$utilisateur->poste = $_POST['sai_poste'];
			$utilisateur->email = $_POST['sai_email'];
			$utilisateur->role = $_POST['sai_role'];
			$utilisateur->etat = $_POST['sai_etat'];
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
		$code_utilisateur = $sol[0]["code_utilisateur"];
        $nom_prenom = $sol[0]["nom_prenom"];
        $login= $sol[0]["login"];
        $mdp= $sol[0]["mdp"];
        $email= $sol[0]["email"];
        $telephone= $sol[0]["telephone"];
        $poste= $sol[0]["poste"];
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
			$solt = $utilisateur->RechercherUtilisateur($_POST['sai_code_utilisateur']);

			if(!empty($_POST['sai_photo']['name']))
			{
				$utilisateur->photo = file_get_contents($_POST['sai_photo']['tmp_name']);
				$utilisateur->type = $_POST['sai_photo']['type'];
			}else
			{
				$utilisateur->photo = $solt[0]["photo"];
				$utilisateur->type = $solt[0]["type"];
			}

			$utilisateur->code_utilisateur = $_POST['sai_code_utilisateur'];
			$utilisateur->nom_prenom = $_POST['sai_nom_prenom'];
			$utilisateur->telephone = $_POST['sai_telephone'];
			$utilisateur->poste = $_POST['sai_poste'];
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
			$utilisateur->code_utilisateur = $_POST['sai_code_utilisateur'];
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
				$_SESSION['code_utilisateur'] = $sol[0]["code_utilisateur"];
				$_SESSION['nom_prenom'] = $sol[0]["nom_prenom"];
				$_SESSION['login'] = $sol[0]["login"];
				$_SESSION['mdp'] = $sol[0]["mdp"];
				$_SESSION['email'] = $sol[0]["email"];
				$_SESSION['telephone'] = $sol[0]["telephone"];
				$_SESSION['role'] = $sol[0]["role"];
				$_SESSION['photo'] = $sol[0]["photo"];
				$_SESSION['type'] = $sol[0]["type"];


	// redirection
				    ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/dashboard');</script>";
            <?php

			}else{
				$message = "<p style='color: red'>login et mot de pass incorrect</p>";
			}

		$utilisateur->code_utilisateur = $_SESSION['code_utilisateur']; // Récupérez le code utilisateur depuis la session
    	$resultat = $utilisateur->Connecter(); // Appelez la méthode Deconnexion du modèle


		}

		include "views/utilisateurs/connexion.php";
	}

	public function Liste()
	{
		if (!isset($_SESSION['code_utilisateur'])) {


                ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php

            
        }
		

		$utilisateur = new utilisateurmodels();
		$ListeUtilisateur = $utilisateur->ListeUtilisateur();

		include "views/utilisateurs/liste_utilisateur.php";
	}

}



 ?>