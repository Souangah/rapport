<?php 

class utilisateurmodels
{
	public $code_utilisateur;
	public $login;
	public $nom_prenom;
	public $email;
	public $mdp;
	public $telephone;
	public $role;
	public $etat;
	public $photo;
	public $type;
	public $poste;
	public $statut;

	public $con;

	public function __construct()
	{
		require "database/db.php";
	}

	public function AjouterUtilisateur()
	{
		$req = $this->con->prepare("INSERT INTO utilisateur VALUES(:code_utilisateur,:nom_prenom,:login,:mdp,:email,:telephone,:poste,:role,:photo,:type,:etat)");
		$req->bindparam(":code_utilisateur",$this->code_utilisateur);
		$req->bindparam(":nom_prenom",$this->nom_prenom);
		$req->bindparam(":login",$this->login);
		$req->bindparam(":mdp",$this->mdp);
		$req->bindparam(":email",$this->email);
		$req->bindparam(":telephone",$this->telephone);
		$req->bindparam(":poste",$this->poste);
		$req->bindparam(":role",$this->role);
		$req->bindparam(":photo",$this->photo);
		$req->bindparam(":type",$this->type);
		$req->bindparam(":etat",$this->etat);
		$sol = $req->execute();
		return $sol;
	}

	public function RechercherUtilisateur($rech)
	{
		$req = $this->con->prepare("SELECT * FROM utilisateur WHERE code_utilisateur=:rech");
		$req->bindparam(":rech",$rech);
		$req->execute();
		$sol = $req->fetchall();
		return $sol;
	}


	public function ModifierUtilisateur()
	{
		$req = $this->con->prepare("UPDATE utilisateur SET nom_prenom=:nom_prenom,telephone=:telephone,poste=:poste,email=:email,
			login=:login,mdp=:mdp,role=:role,photo=:photo,type=:type,etat=:etat WHERE code_utilisateur=:code_utilisateur");
		$req->bindparam(":code_utilisateur",$this->code_utilisateur);
		$req->bindparam(":nom_prenom",$this->nom_prenom);
		$req->bindparam(":telephone",$this->telephone);
		$req->bindparam(":poste",$this->poste);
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
		$req = $this->con->prepare("DELETE FROM utilisateur WHERE code_utilisateur=:code_utilisateur");
		$req->bindparam(":code_utilisateur",$this->code_utilisateur);
		$sol = $req->execute();
		return $sol;
	}


	public function inscription()
	{
		$req = $this->con->prepare("INSERT INTO utilisateur VALUES(:code_utilisateur,:nom_prenom,:login,:mdp,:email,:telephone,:role,:photo,:type,:etat)");
		$req->bindparam(":code_utilisateur",$this->code_utilisateur);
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


	public function NombreTacheEnAttente($code_utilisateur)
	{
		$req = $this->con->prepare("SELECT COUNT(*) as nombre FROM tache WHERE code_utilisateur=:code_utilisateur AND etat='En attente' ");
		$req->execute([':code_utilisateur' => $code_utilisateur]);
		$sol = $req->fetchAll();
		return $sol;
	}

	public function NombreTacheEncours($code_utilisateur)
	{
		$req = $this->con->prepare("SELECT COUNT(*) as nombre FROM tache WHERE code_utilisateur=:code_utilisateur AND etat='En cours' ");
		$req->execute([':code_utilisateur' => $code_utilisateur]);
		$sol = $req->fetchAll();
		return $sol;
	}

	public function NombreTacheTerminer($code_utilisateur)
	{
		$req = $this->con->prepare("SELECT COUNT(*) as nombre FROM tache WHERE code_utilisateur=:code_utilisateur AND etat='Terminer' ");
		$req->execute([':code_utilisateur' => $code_utilisateur]);
		$sol = $req->fetchAll();
		return $sol;
	}



// deconnection


public function Deconnexion()
{
    $statut = "Déconnecté";
    $req = $this->con->prepare("UPDATE utilisateur SET statut=:statut WHERE code_utilisateur=:code_utilisateur");
    $req->bindParam(":code_utilisateur", $this->code_utilisateur);
    $req->bindParam(":statut", $statut);
    $sol = $req->execute();
    return $sol;
}


public function Connecter()
{
    $statut = "Connecté";
    $req = $this->con->prepare("UPDATE utilisateur SET statut=:statut WHERE code_utilisateur=:code_utilisateur");
    $req->bindParam(":code_utilisateur", $this->code_utilisateur);
    $req->bindParam(":statut", $statut);
    $sol = $req->execute();
    return $sol;
}

}
 ?>

