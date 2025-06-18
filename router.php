<?php 
require "controllers/EmployeController.php";
require "controllers/UtilisateurController.php";
require "controllers/TacheController.php";
require "controllers/AttributionController.php";

if(isset($_GET['c']) and isset($_GET['a']))
{
	$controller = $_GET['c'];
	$action = $_GET['a'];

	if(class_exists($controller) and method_exists($controller, $action))
	{
		$diako = new $controller();
		$diako->$action();
	}else{
		echo "404";
	}
}



 ?>