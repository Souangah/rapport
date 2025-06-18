<?php 

class tachemodels
{
	public $id_tache;
	public $libelle;
	public $description;
	public $date_debut;
	public $date_fin;
	public $etat;


	public $con;

	public function __construct()
	{
		 include "database/db.php";
	}

	public function AjouterTache()
	{
		$req = $this->con->prepare("INSERT INTO tache VALUES (:id_tache, :libelle, :description, :date_debut, :date_fin, :etat)");
		$req->bindparam(":id_tache",$this->id_tache);
		$req->bindparam(":libelle",$this->libelle);
		$req->bindparam(":description",$this->description);
		$req->bindparam(":date_debut",$this->date_debut);
		$req->bindparam(":date_fin",$this->date_fin);
		$req->bindparam(":etat",$this->etat);
		$sol = $req->execute();
		return $sol;
	}

	public function ListeTache()
	{
		$req = $this->con->prepare("SELECT * FROM tache");
		$req->execute();
		$sol = $req->fetchall();
		return $sol;
	}
}





 ?>