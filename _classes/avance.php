<?php

/**
 * 
 */
class avance
{
    public $ID_AVANCE;
    public $ID_ENS;
    public $ID_MOIS;
    public $ID_ANNEE_SCOLAIRITE;
    public $MONTANT_AVANCE;
    public $DATE_AVANCE;
    public $INFO;


    public function __construct($ID_AVANCE)
    {
        global $db;

        $ID_AVANCE = str_secur($ID_AVANCE);

        $req = $db->fetch('SELECT * FROM avance WHERE ID_AVANCE = ?', [$ID_AVANCE], false);
        $data = $req;

        $this->ID_AVANCE = $ID_AVANCE;
        $this->ID_ENS = $data['ID_ENS'];
        $this->ID_MOIS = $data['ID_MOIS'];
        $this->ID_ANNEE_SCOLAIRITE = $data['ID_ANNEE_SCOLAIRITE'];
        $this->MONTANT_AVANCE = $data['MONTANT_AVANCE'];
        $this->DATE_AVANCE = $data['DATE_AVANCE'];
        $this->INFO = $data['INFO'];
    }

       public static function AJOUT_AVANCE($ID_ENS, $ID_MOIS, $ID_ANNEE_SCOLARITE, $MONTANT_AVANCE, $DATE_AVANCE, $INFO)
       {
           global $db;

           $req = $db->fetch('INSERT INTO avance (ID_ENS,ID_MOIS,ID_ANNEE_SCOLARITE,MONTANT_AVANCE,DATE_AVANCE,INFO) VALUES (?,?,?,?,?,?)', [$ID_ENS,$ID_MOIS,$ID_ANNEE_SCOLARITE,$MONTANT_AVANCE,$DATE_AVANCE,$INFO], false);
           return $req;
       }

       static function LISTE_AVANCE_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM enseignant, avance, mois,annee_scolaire where avance.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=avance.ID_ENS AND mois.ID_MOIS=avance.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_AVANCE_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_AVANCE) as avance FROM enseignant, avance, mois,annee_scolaire where avance.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=avance.ID_ENS AND mois.ID_MOIS=avance.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_AVANCE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_AVANCE) as avance FROM enseignant, avance, mois,annee_scolaire where avance.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=avance.ID_ENS AND mois.ID_MOIS=avance.ID_MOIS', [], true);
        return $req;

    }

    static function RECHERCHE_AVANCE_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT * FROM enseignant, avance , mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=avance.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=avance.ID_ENS AND mois.ID_MOIS=avance.ID_MOIS AND DATE_AVANCE BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function TOTAL_RECHERCHE_AVANCE_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT SUM(MONTANT_AVANCE) as total FROM enseignant, avance, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=avance.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=avance.ID_ENS AND mois.ID_MOIS=avance.ID_MOIS AND DATE_AVANCE BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function deleteOneAvance($ID_AVANCE)
    {
        global $db;

        $ID_AVANCE = str_secur($ID_AVANCE);

        $req = $db->fetch('
            DELETE 
            FROM avance  
            WHERE ID_AVANCE = ?
            ',
            [$ID_AVANCE], false);
        $data = $req;
        return $data;
    } 

    static function MODIFICATION_AVANCE($ID_MOIS,$ID_ANNEE_SCOLARITE,$MONTANT_AVANCE,$DATE_AVANCE,$INFO,$ID_AVANCE)
    {
        global $db;
    
           $reqProduct = $db->fetch(" UPDATE avance SET ID_MOIS  = ?, ID_ANNEE_SCOLARITE  = ?,MONTANT_AVANCE = ?, DATE_AVANCE = ?, INFO = ?  WHERE avance.ID_AVANCE = ?",[$ID_MOIS,$ID_ANNEE_SCOLARITE,$MONTANT_AVANCE,$DATE_AVANCE,$INFO,$ID_AVANCE], false);
    
            return $reqProduct;
    
    }
}