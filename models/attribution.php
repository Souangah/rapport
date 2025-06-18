<?php 

class attributionmodels
{
	public $id_tache;
	public $matricule;
	public $date;

	public $con;

	public function __construct()
	{
		require 'database/db.php';
	}

	public function AttributionTache()
	{
		$req = $this->con->prepare("INSERT INTO attribution VALUES(:matricule,:id_tache,:date)");
		$req->bindparam(":matricule",$this->matricule);
		$req->bindparam(":id_tache",$this->id_tache);
		$req->bindparam(":date",$this->date);
		$sol=$req->execute();
		return $sol;
	}


public function ListeEmploye()
{
	$req = $this->con->prepare("SELECT * FROM employe");
	$req->execute();
	$sol = $req->fetchAll();
	return $sol;
}

public function ListeTache()
{
	$req = $this->con->prepare("SELECT * FROM tache");
	$req->execute();
	$sol = $req->fetchAll();
	return $sol;
}

public function RechercherEmploye($matricule)
{
	$req = $this->con->prepare("SELECT * FROM employe WHERE matricule=:matricule");
	$req->bindparam(":matricule",$matricule);
	$req ->execute();
	$sol = $req->fetchall();
	return $sol;
}

public function RechercherTache($id_tache)
{
	$req = $this->con->prepare("SELECT * FROM tache WHERE id_tache=:id_tache");
	$req->bindparam(":id_tache",$id_tache);
	$req->execute();
	$sol = $req->fetchall();
	return $sol;
}

public function ListeAtribution()
{
	$req = $this->con->prepare("SELECT * FROM attribution");
	$req->execute();
	$sol = $req->fetchall();
	return $sol;
}

}

 ?>