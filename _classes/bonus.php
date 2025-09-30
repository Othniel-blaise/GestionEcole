<?php

/**
 * 
 */
class bonus
{
    public $ID_BONUS;
    public $ID_ENS;
    public $ID_ANNEE_SCOLARITE;
    public $ID_MOIS;
    public $MONTANT_BONUS;
    public $DATE_BONUS;
    public $INFO;
    public function __construct($ID_BONUS)
    {
        global $db;

        $ID_BONUS = str_secur($ID_BONUS);

        $req = $db->fetch('SELECT * FROM autre_bonus WHERE ID_BONUS = ?', [$ID_BONUS], false);
        $data = $req;

        $this->ID_BONUS = $ID_BONUS;
        $this->ID_ENS = $data['ID_ENS'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->ID_MOIS = $data['ID_MOIS'];
        $this->MONTANT_BONUS = $data['MONTANT_BONUS'];
        $this->DATE_BONUS = $data['DATE_BONUS'];
        $this->INFO = $data['INFO'];
    }

       public static function AJOUT_BONUS($ID_ENS, $ID_ANNEE_SCOLARITE, $ID_MOIS, $MONTANT_BONUS, $DATE_BONUS, $INFO)
       {
           global $db;

           $req = $db->fetch('INSERT INTO autre_bonus (ID_ENS,ID_ANNEE_SCOLARITE,ID_MOIS,MONTANT_BONUS,DATE_BONUS,INFO) VALUES (?,?,?,?,?,?)', [$ID_ENS,$ID_ANNEE_SCOLARITE,$ID_MOIS,$MONTANT_BONUS,$DATE_BONUS,$INFO], false);
           return $req;
       }

       static function LISTE_BONUS_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM enseignant, autre_bonus, mois,annee_scolaire where autre_bonus.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=autre_bonus.ID_ENS AND mois.ID_MOIS=autre_bonus.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_BONUS_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_BONUS) as bonus FROM enseignant, autre_bonus, mois,annee_scolaire where autre_bonus.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=autre_bonus.ID_ENS AND mois.ID_MOIS=autre_bonus.ID_ANNEE_SCOLARITE AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_BONUS() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_BONUS) as bonus FROM enseignant, autre_bonus, mois,annee_scolaire where autre_bonus.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=autre_bonus.ID_ENS AND mois.ID_MOIS=autre_bonus.ID_ANNEE_SCOLARITE', [], true);
        return $req;

    }
    
    static function RECHERCHE_BONUS_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT * FROM enseignant, autre_bonus , mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=autre_bonus.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=autre_bonus.ID_ENS AND mois.ID_MOIS=autre_bonus.ID_MOIS AND DATE_BONUS BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function TOTAL_RECHERCHE_BONUS_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT SUM(MONTANT_BONUS) as total FROM enseignant, autre_bonus, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=autre_bonus.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=autre_bonus.ID_ENS AND mois.ID_MOIS=autre_bonus.ID_MOIS AND DATE_BONUS BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function deleteOneBonus($ID_BONUS)
    {
        global $db;

        $ID_BONUS = str_secur($ID_BONUS);

        $req = $db->fetch('
            DELETE 
            FROM autre_bonus  
            WHERE ID_BONUS = ?
            ',
            [$ID_BONUS], false);
        $data = $req;
        return $data;
    } 

    static function MODIFICATION_AVANCE($ID_MOIS , $ID_ANNEE_SCOLARITE , $MONTANT_BONUS, $DATE_BONUS,$INFO,$ID_BONUS)
    {
        global $db;
    
           $reqProduct = $db->fetch("UPDATE autre_bonus SET ID_MOIS  = ?, ID_ANNEE_SCOLARITE  = ?,MONTANT_BONUS = ?, DATE_BONUS = ?, INFO = ?  WHERE autre_bonus.ID_BONUS = ?",[$ID_MOIS , $ID_ANNEE_SCOLARITE , $MONTANT_BONUS, $DATE_BONUS,$INFO,$ID_BONUS], false);
    
            return $reqProduct;
    
    }

}