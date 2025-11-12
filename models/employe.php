<?php 

class employemodels
{
	public $code_employe;
	public $nom_prenom;
	public $telephone;
	public $poste;
	public $code_utilisateur;
	public $role;
	public $login;
	public $mdp;
	public $etat;
	public $statut;

	

	public $con;


public function __construct()
{
	require "database/db.php";
}

public function AjouterEmploye()
{
	$etat = "Actif";
	$req = $this->con->prepare("INSERT INTO employe VALUES(:code_employe, :nom_prenom,:poste,:telephone)");
	$req->bindparam(":code_employe",$this->code_employe);
	$req->bindparam(":nom_prenom",$this->nom_prenom);
	$req->bindparam(":poste",$this->poste);
	$req->bindparam(":telephone",$this->telephone);
	$sol = $req->execute();
	return $sol;
}

public function CreerUtilisateur()
{
	$req = $this->con->prepare("INSERT INTO utilisateur(code_utilisateur, nom_prenom, login, mdp, telephone, poste, role, etat, statut) 
		VALUES(:code_utilisateur,:nom_prenom,:login,:mdp,:telephone,:poste,:role,:etat,:statut)");
	$req->bindparam(":code_utilisateur",$this->code_utilisateur);
	$req->bindparam(":nom_prenom",$this->nom_prenom);
	$req->bindparam(":login",$this->login);
	$req->bindparam(":mdp",$this->mdp);
	$req->bindparam(":telephone",$this->telephone);
	$req->bindparam(":poste",$this->poste);
	$req->bindparam(":role",$this->role);
	$req->bindparam(":etat",$this->etat);
	$req->bindparam(":statut",$this->statut);
	$sol = $req->execute();
	return $sol;
}

public function RechercherEmploye($rech)
{
	$req = $this->con->prepare("SELECT * FROM employe WHERE code_employe=:rech");
	$req->bindparam(":rech",$rech);
	$req->execute();
	$sol = $req->fetchall();
	return $sol;
}

public function ModifierEmploye()
{
	$req = $this->con->prepare("UPDATE employe SET nom_prenom=:nom_prenom,poste=:poste,telephone=:telephone WHERE code_employe=:code_employe");
	$req->bindparam(":code_employe",$this->code_employe);
	$req->bindparam(":nom_prenom",$this->nom_prenom);
	$req->bindparam(":poste",$this->poste);
	$req->bindparam(":telephone",$this->telephone);
	$sol = $req->execute();
	return $sol;
}

public function SupprimerEmploye()
{
	$req=$this->con->prepare("DELETE FROM employe WHERE code_employe=:code_employe");
	$req->bindparam(":code_employe",$this->code_employe);
	$sol=$req->execute();
	return $sol;
}

public function ListeEmploye()
{
	$req = $this->con->prepare("SELECT * FROM employe");
	$req->execute();
	$sol = $req->fetchall();
	return $sol;
}

}


 ?>