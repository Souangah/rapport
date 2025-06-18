<?php 
$con = new PDO("mysql:host=localhost;dbname=demo","root","");


$json = file_get_contents("php://input");
$data = json_decode($json);

$mat = $data["matricule"];
$name = $data["nom"];
$prename = $data["prenom"];

$req = $con->prepare("INSERT INTO stagiaire VALUES(:matricule,:nom,:prenom)");
	$req->bindparam(":matricule",$mat);
	$req->bindparam(":nom",$name);
	$req->bindparam(":prenom",$prename);
	$sol = $req->execute();
	if($sol==true){
		$message = "Succes";
	}else{
		$message = "Succes";
	}

print_r(json_encode($message));

 ?>