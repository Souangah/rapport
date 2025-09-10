<?php 

if(!empty($_SESSION['role']))
{
	if($_SESSION['role'] == "Superviseur"){
		include "config/menu/Administrateur.php";
	}
}


if(!empty($_SESSION['role']))
{
	if($_SESSION['role'] == "Membre")
	{
		include "config/menu/Membre.php";
	}
}


 ?>


 <?php
if(!empty($_SESSION['role'])){ 
      if($_SESSION['role'] != "Superviseur" and $_SESSION['role'] != "Membre") {
                    session_destroy();
                    ?>
    <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/Connexion');</script>";
        <?php
                exit();
                } }
            ?>