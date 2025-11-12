<?php 

require "models/tache.php";

class Tache
{
    // ➕ Enregistrement d'une tâche
    public function enregistrement()
    {
        if (!isset($_SESSION['code_utilisateur'])) {

                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }
        
        $tache = new TacheModels();

        $codeId = "TACH-" . date("YmdHis");

        $Liste_utilisateur = $tache->ListeUtilisateur();
        $message = "";

        if (isset($_POST['btn_ajouter'])) {
            $rechTache = $tache->RechercherTache($_POST['sai_code_tache']);
            
            if (empty($rechTache)) {
                $tache->code_tache = $_POST['sai_code_tache'];
                $tache->code_utilisateur = $_POST['sai_code_utilisateur']; // ✅ changé
                $tache->libelle = $_POST['sai_libelle'];
                $tache->description = $_POST['sai_description'];
                $tache->date_debut = $_POST['sai_date_debut'];
                $tache->date_fin = $_POST['sai_date_fin'];
                $tache->etat = $_POST['sai_etat'];

                $sol = $tache->AjouterTache();
                if ($sol == true) {
                    $message = "succes";
                } else {
                    $message = "echec";
                }
            } else {
                $message = "Tâche déjà enregistrée";
            }
        }

        include "views/taches/enregistrement-tache.php";
    }


    // 📋 Liste des tâches de l'utilisateur connecté
    public function ListeTache()
    {
        if (!isset($_SESSION['code_utilisateur'])) {

                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; // ✅ remplacé id_employe
        $tache = new TacheModels();
        $liste = $tache->ListeTaches($code_utilisateur);

         if (isset($_POST['btn_valider'])) {
            $tache->code_tache = $_POST['code_tache'];
            $sol = $tache->TacheAttente();
        }

        include "views/taches/tache-employe.php";
    }


    public function EnCours()
    {
        if (!isset($_SESSION['code_utilisateur'])) {

                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; // ✅ remplacé id_employe
        $tache = new TacheModels();
        $liste = $tache->TacheEnCour($code_utilisateur);

          if (isset($_POST['btn_terminer'])) {
            $tache->code_tache = $_POST['code_tache'];
            $sol = $tache->TacheTerminer();
        }
    include "views/taches/tache-en-cour.php";
    }



     public function Effectue()
    {
        if (!isset($_SESSION['code_utilisateur'])) {
            
                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; 
        $tache = new TacheModels();
        $liste = $tache->TacheEffectue($code_utilisateur);

    include "views/taches/tache-effectue.php";
    }

        public function TotalTacheEnAttente()
    {
        if (!isset($_SESSION['code_utilisateur'])) {
            
                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; 
        $tache = new TacheModels();
        $liste = $tache->TacheEffectue($code_utilisateur);

    include "views/taches/tache-effectue.php";
    }

        public function TotalTacheEnCours()
    {
        if (!isset($_SESSION['code_utilisateur'])) {
            
                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; 
        $tache = new TacheModels();
        $liste = $tache->TacheEffectue($code_utilisateur);

    include "views/taches/tache-effectue.php";
    }


        public function TotalTacheTerminer()
    {
        if (!isset($_SESSION['code_utilisateur'])) {
            
                 ?>
            <script type='text/javascript'>document.location.replace('<?php if(substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])),-1) =="/"){ echo (substr(((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"])), 0,-1)); }else{ echo ((isset($_SERVER["HTTPS"]) ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].dirname($_SERVER["PHP_SELF"]));} ?>/utilisateur/deconnexion');</script>";
            <?php
        }

        $code_utilisateur = $_SESSION['code_utilisateur']; 
        $tache = new TacheModels();
        $liste = $tache->TacheEffectue($code_utilisateur);

    include "views/taches/tache-effectue.php";
    }
}

?>
