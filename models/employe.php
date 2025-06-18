<?php 

class employemodels
{
	public $matricule;
	public $nom_prenom;
	public $telephone;
	public $poste;

	

	public $con;


public function __construct()
{
	require "database/db.php";
}

public function AjouterEmploye()
{
	$etat = "Actif";
	$req = $this->con->prepare("INSERT INTO employe VALUES(:matricule, :nom_prenom,:poste,:telephone)");
	$req->bindparam(":matricule",$this->matricule);
	$req->bindparam(":nom_prenom",$this->nom_prenom);
	$req->bindparam(":poste",$this->poste);
	$req->bindparam(":telephone",$this->telephone);
	$sol = $req->execute();
	return $sol;
}

public function RechercherEmploye($rech)
{
	$req = $this->con->prepare("SELECT * FROM employe WHERE matricule=:rech");
	$req->bindparam(":rech",$rech);
	$req->execute();
	$sol = $req->fetchall();
	return $sol;
}

public function ModifierEmploye()
{
	$req = $this->con->prepare("UPDATE employe SET nom_prenom=:nom_prenom,poste=:poste,telephone=:telephone WHERE matricule=:matricule");
	$req->bindparam(":matricule",$this->matricule);
	$req->bindparam(":nom_prenom",$this->nom_prenom);
	$req->bindparam(":poste",$this->poste);
	$req->bindparam(":telephone",$this->telephone);
	$sol = $req->execute();
	return $sol;
}

public function SupprimerEmploye()
{
	$req=$this->con->prepare("DELETE FROM employe WHERE matricule=:matricule");
	$req->bindparam(":matricule",$this->matricule);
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