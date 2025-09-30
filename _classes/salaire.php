<?php

/**
 * 
 */
class salaire
{
    public $ID_SALAIRE;
    public $ID_ENS;
    public $ID_MOIS;
    public $ID_ANNEE_SCOLARITE;
    public $MONTANT_SALAIRE;
    public $DATE_SALAIRE;
    public $DEDUCTION_SALAIRE;
    public $LIBELLE_DEDUCTION;
 

    public function __construct($ID_SALAIRE)
    {
        global $db;

        $ID_SALAIRE = str_secur($ID_SALAIRE);

        $req = $db->fetch('SELECT * FROM salaire WHERE ID_SALAIRE = ?', [$ID_SALAIRE], false);
        $data = $req;

        $this->ID_SALAIRE = $ID_SALAIRE;
        $this->ID_ENS = $data['ID_ENS'];
        $this->ID_MOIS = $data['ID_MOIS'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->MONTANT_SALAIRE = $data['MONTANT_SALAIRE'];
        $this->DATE_SALAIRE = $data['DATE_SALAIRE'];
        $this->DEDUCTION_SALAIRE = $data['DEDUCTION_SALAIRE'];
        $this->LIBELLE_DEDUCTION = $data['LIBELLE_DEDUCTION'];
        

 
    }

       public static function AJOUT_SALAIRE($ID_ENS,$ID_MOIS,$ID_ANNEE_SCOLARITE,$MONTANT_SALAIRE,$DATE_SALAIRE,$DEDUCTION_SALAIRE,$LIBELLE_DEDUCTION)
       {
           global $db;

           $req = $db->fetch('INSERT INTO salaire (ID_ENS,ID_MOIS,ID_ANNEE_SCOLARITE,MONTANT_SALAIRE,DATE_SALAIRE,DEDUCTION_SALAIRE,LIBELLE_DEDUCTION) VALUES (?,?,?,?,?,?,?)', [$ID_ENS,$ID_MOIS,$ID_ANNEE_SCOLARITE,$MONTANT_SALAIRE,$DATE_SALAIRE,$DEDUCTION_SALAIRE,$LIBELLE_DEDUCTION], false);
           return $req;
       }


       static function LISTE_SALAIRE_ENSEI($ID_ENS,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM enseignant,salaire,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND enseignant.ID_ENS=salaire.ID_ENS  AND enseignant.ID_ENS= ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_ENS,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }
    static function LISTE_SALAIRE_ENS2($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function LISTE_SALAIRE_ANNEE($ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT * FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function TOTAL_LISTE_SALAIRE_ANNEE($ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT SUM(MONTANT_SALAIRE) as salaire FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function TOTAL_LISTE_DEDUCTION_ANNEE($ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    //mois

    static function LISTE_SALAIRE_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT * FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_MOIS = ? AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_MOIS,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function TOTAL_LISTE_SALAIRE_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT SUM(MONTANT_SALAIRE) as salaire FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_MOIS = ? AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_MOIS,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function TOTAL_LISTE_DEDUCTION_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE) {

        global $db;


        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND salaire.ID_MOIS = ? AND salaire.ID_ANNEE_SCOLARITE = ?', [$ID_MOIS,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    // fin mois

    static function RECHERCHE_SALAIRE_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT * FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND DATE_SALAIRE BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function TOTAL_RECHERCHE_SALAIRE_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT SUM(MONTANT_SALAIRE) as salaire FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND DATE_SALAIRE BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function TOTAL_RECHERCHE_DEDUCTION_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND DATE_SALAIRE BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function LISTE_DEDUCTION_ENS($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND DEDUCTION_SALAIRE != 0 AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_DEDUCTION_ENS($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_SALAIRE_ENS($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_SALAIRE) as salaire FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_SALAIRE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_SALAIRE) as salaire FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS', [], true);
        return $req;

    }

    static function TOTAL_DEDUCTION() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS', [], true);
        return $req;

    }

    static function TOTAL_DEDUCTION_ENS_ANNEE($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(DEDUCTION_SALAIRE) as deduction FROM enseignant, salaire, mois,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=salaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=salaire.ID_ENS AND mois.ID_MOIS=salaire.ID_MOIS AND enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function deleteOneSalaire($ID_SALAIRE)
    {
        global $db;

        $ID_SALAIRE = str_secur($ID_SALAIRE);

        $req = $db->fetch('
            DELETE 
            FROM salaire  
            WHERE ID_SALAIRE = ?
            ',
            [$ID_SALAIRE], false);
        $data = $req;
        return $data;
    } 

    static function MODIFICATION_SALAIRE($ID_MOIS,$MONTANT_SALAIRE,$DATE_SALAIRE,$DEDUCTION_SALAIRE,$LIBELLE_DEDUCTION,$ID_SALAIRE)
    {
        global $db;

        //die(var_dump($LIBELLE_DEDUCTION));
        //$reqProduct = $db->fetch('UPDATE `salaire` SET `ID_ENS`= ?, `ID_MOIS ` = ?, `MONTANT_SALAIRE` = ?, `DATE_SALAIRE` = ?, `DEDUCTION_SALAIRE` = ?, `LIBELLE_DEDUCTION` = ?  WHERE `salaire`.`ID_SALAIRE` = ?',[9,$ID_MOIS, $MONTANT_SALAIRE, $DATE_SALAIRE, $DEDUCTION_SALAIRE, $LIBELLE_DEDUCTION, $ID_SALAIRE], false);
        $reqProduct = $db->fetch("UPDATE salaire SET ID_MOIS = ?, MONTANT_SALAIRE = ?, DATE_SALAIRE = ?, DEDUCTION_SALAIRE = ?, LIBELLE_DEDUCTION = ?  WHERE salaire.ID_SALAIRE = ?",[$ID_MOIS,$MONTANT_SALAIRE, $DATE_SALAIRE, $DEDUCTION_SALAIRE, $LIBELLE_DEDUCTION, $ID_SALAIRE], false);
        //$reqProduct = $db->fetch('UPDATE salaire SET ID_MOIS = $ID_MOIS, MONTANT_SALAIRE = ?, DATE_SALAIRE = ?, DEDUCTION_SALAIRE = ?, LIBELLE_DEDUCTION = ?  WHERE salaire.ID_SALAIRE = ?',[$ID_MOIS, $MONTANT_SALAIRE, $DATE_SALAIRE, $DEDUCTION_SALAIRE, $LIBELLE_DEDUCTION, $ID_SALAIRE], false);
        return $reqProduct;

    }
static function LISTE_MOIS() 
{

    global $db;

    $req = $db->fetch('SELECT * FROM `mois`', [], true);
    return $req;

}
}