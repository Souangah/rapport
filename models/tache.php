<?php 

class TacheModels
{
    public $code_tache;
    public $libelle;
    public $description;
    public $date_debut;
    public $date_fin;
    public $etat;
    public $code_utilisateur; // 🔥 au lieu de code_employe

    public $con;

    public function __construct()
    {
        include "database/db.php";
    }

    // ➕ Ajouter une tâche
    public function AjouterTache()
    {
        $req = $this->con->prepare("INSERT INTO tache 
            (code_tache, code_utilisateur, libelle, description, date_debut, date_fin, etat) 
            VALUES (:code_tache, :code_utilisateur, :libelle, :description, :date_debut, :date_fin, :etat)");

        $req->bindParam(":code_tache", $this->code_tache);
        $req->bindParam(":code_utilisateur", $this->code_utilisateur);
        $req->bindParam(":libelle", $this->libelle);
        $req->bindParam(":description", $this->description);
        $req->bindParam(":date_debut", $this->date_debut);
        $req->bindParam(":date_fin", $this->date_fin);
        $req->bindParam(":etat", $this->etat);

        return $req->execute();
    }

    // 📋 Liste des tâches en attente
    public function ListeTache()
    {
        $req = $this->con->prepare("SELECT * FROM tache WHERE etat = 'En attente'");
        $req->execute();
        return $req->fetchAll();
    }




    // 👥 Liste des utilisateurs
    public function ListeUtilisateur()
    {
        $req = $this->con->prepare("SELECT * FROM utilisateur");
        $req->execute();
        return $req->fetchAll();
    }

    // 🔍 Rechercher une tâche par code
    public function RechercherTache($rech)
    {
        $req = $this->con->prepare("SELECT * FROM tache WHERE code_tache = :rech");
        $req->bindParam(":rech", $rech);
        $req->execute();
        return $req->fetchAll();
    }

    // 🚧 Mettre une tâche en cours
    public function TacheAttente()
    {
        $req = $this->con->prepare("UPDATE tache SET etat = :etat WHERE code_tache = :code_tache");
        $req->bindValue(":etat", "En cours");
        $req->bindParam(":code_tache", $this->code_tache);
        return $req->execute();
    }

    // ✅ Terminer une tâche
    public function TacheTerminer()
    {
        $req = $this->con->prepare("UPDATE tache SET etat = :etat WHERE code_tache = :code_tache");
        $req->bindValue(":etat", "Terminer");
        $req->bindParam(":code_tache", $this->code_tache);
        return $req->execute();
    }

    // 📋 Liste des tâches en attente de l’utilisateur connecté
    public function ListeTaches($code_utilisateur)
    {
        $sql = ("SELECT t.*, u.nom_prenom, u.poste 
                FROM tache t
                INNER JOIN utilisateur u 
                    ON t.code_utilisateur = u.code_utilisateur
                WHERE t.code_utilisateur = :code_utilisateur AND t.etat='En attente' ");
        
        $req = $this->con->prepare($sql);
        $req->execute(['code_utilisateur' => $code_utilisateur]);
        return $req->fetchAll();
    }

        // 📋 Liste des tâches en cours de l'utilisateur connecté
    public function TacheEnCour($code_utilisateur)
    {
        $req = $this->con->prepare("SELECT t.*, u.nom_prenom, u.poste
         FROM tache t 
         INNER JOIN utilisateur u 
         ON t.code_utilisateur = u.code_utilisateur
          WHERE t.code_utilisateur = :code_utilisateur AND  t.etat = 'En cours'");
        $req->execute(['code_utilisateur' => $code_utilisateur]);
        return $req->fetchAll();
    }

       // 📋 Liste des tâches terminées
    public function TacheEffectue($code_utilisateur)
    {
        $req = $this->con->prepare("SELECT t.*, u.nom_prenom, u.poste
         FROM tache t 
         INNER JOIN utilisateur u
         ON t.code_utilisateur = u.code_utilisateur 
          WHERE t.code_utilisateur =:code_utilisateur AND t.etat = 'Terminer'");
        $req->execute(['code_utilisateur' => $code_utilisateur]);
        return $req->fetchAll();
    }


    // dashboard administrateur

  public function ListeTacheAttente()
  {
      $req = $this->con->prepare("SELECT * FROM tache WHERE etat = 'En attente'");
    $req->execute();
    $sol = $req->fetchall();
    return $sol;
  }

        // tache en attente
  public function ListeTacheCours()
  {
      $req = $this->con->prepare("SELECT * FROM tache WHERE etat = 'En cours'");
    $req->execute();
    $sol = $req->fetchall();
    return $sol;
  }

        // tache en cour

     public function ListeTacheTerminer()
  {
      $req = $this->con->prepare("SELECT * FROM tache WHERE etat = 'Terminer'");
    $req->execute();
    $sol = $req->fetchall();
    return $sol;
  }

}

?>
