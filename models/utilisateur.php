<?php 

class utilisateurmodels
{
	public $id_utilisateur;
	public $login;
	public $nom_prenom;
	public $email;
	public $mdp;
	public $telephone;
	public $role;
	public $etat;
	public $photo;
	public $type;

	public $con;

	public function __construct()
	{
		require "database/db.php";
	}

	public function AjouterUtilisateur()
	{
		$req = $this->con->prepare("INSERT INTO utilisateur VALUES(:id_utilisateur,:nom_prenom,:login,:mdp,:email,:telephone,:role,:photo,:type,:etat)");
		$req->bindparam(":id_utilisateur",$this->id_utilisateur);
		$req->bindparam(":nom_prenom",$this->nom_prenom);
		$req->bindparam(":login",$this->login);
		$req->bindparam(":mdp",$this->mdp);
		$req->bindparam(":email",$this->email);
		$req->bindparam(":telephone",$this->telephone);
		$req->bindparam(":role",$this->role);
		$req->bindparam(":photo",$this->photo);
		$req->bindparam(":type",$this->type);
		$req->bindparam(":etat",$this->etat);
		$sol = $req->execute();
		return $sol;
	}

	public function RechercherUtilisateur($rech)
	{
		$req = $this->con->prepare("SELECT * FROM utilisateur WHERE id_utilisateur=:rech");
		$req->bindparam(":",$rech);
		$req->execute();
		$sol = $req->fetchall();
		return $sol;
	}


	public function ModifierUtilisateur()
	{
		$req = $this->con->prepare("UPDATE utilisateur SET nom_prenom=:nom_prenom,telephone=:telephone,email=:email,login=:login,mdp=:mdp,role=:role,photo=:photo,type=:type,etat=:etat WHERE id_utilisateur=:id_utilisateur");
		$req->bindparam(":id_utilisateur",$this->id_utilisateur);
		$req->bindparam(":nom_prenom",$this->nom_prenom);
		$req->bindparam(":telephone",$this->telephone);
		$req->bindparam(":email",$this->email);
		$req->bindparam(":login",$this->login);
		$req->bindparam(":mdp",$this->mdp);
		$req->bindparam(":role",$this->role);
		$req->bindparam(":photo",$this->photo);
		$req->bindparam(":type",$this->type);
		$req->bindparam(":etat",$this->etat);
		$sol = $req->execute();
		return $sol;
	}

	public function SupprimerUtilisateur()
	{
		$req = $this->con->prepare("DELETE FROM utilisateur WHERE id_utilisateur=:id_utilisateur");
		$req->bindparam(":id_utilisateur",$this->id_utilisateur);
		$sol = $req->execute();
		return $sol;
	}

	public function inscription()
	{
		$req = $this->con->prepare("INSERT INTO utilisateur VALUES(:id_utilisateur,:nom_prenom,:login,:mdp,:email,:telephone,:role,:photo,:type,:etat)");
		$req->bindparam(":id_utilisateur",$this->id_utilisateur);
		$req->bindparam(":nom_prenom",$this->nom_prenom);
		$req->bindparam(":login",$this->login);
		$req->bindparam(":mdp",$this->mdp);
		$req->bindparam(":telephone",$this->telephone);
		$req->bindparam(":email",$this->email);
		$req->bindparam(":photo",$this->photo);
		$req->bindparam(":type",$this->type);
		$req->bindparam(":role",$this->role);
		$req->bindparam(":etat",$this->etat);
		$sol = $req->execute();
		return $sol;
	}


	public function connexion()
	{

		$req = $this->con->prepare("SELECT * FROM utilisateur WHERE login=:login and mdp=:mdp");
		$req->bindparam(":login",$this->login);
		$req->bindparam(":mdp",$this->mdp);
		$req->execute();
		$sol=$req->fetchall();
		return $sol;

	}

	public function ListeUtilisateur()
	{
		$req = $this->con->prepare("SELECT * FROM utilisateur");
		$req->execute();
		$sol = $req->fetchAll();
		return $sol;
	}

}



 ?>

