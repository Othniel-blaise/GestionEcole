<?php

/**
 * 
 */
class cantine
{
    public $ID_CANTINE;
    PUBLIC $ID_ELEVE;
    public $ID_MOIS;
    PUBLIC $ID_ANNEE_SCOLARITE;
    public $DATE_CANTINE;
    PUBLIC $MONTANT_CANTINE;

    
    function __construct($ID_CANTINE)
    {
        global $db;

        $ID_CANTINE = str_secur($ID_CANTINE);

        $req = $db->fetch('SELECT * FROM cantine WHERE ID_CANTINE = ?', [$ID_CANTINE], false);
        $data = $req;

        $this->ID_CANTINE = $ID_CANTINE;
        $this->ID_ELEVE = $data['ID_ELEVE'];
        $this->ID_MOIS = $data['ID_MOIS'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->DATE_CANTINE = $data['DATE_CANTINE'];
        $this->MONTANT_CANTINE = $data['MONTANT_CANTINE'];

        
        
        
    }

    static function AJOUT_CANTINE($ID_ELEVE,$ID_MOIS,$ID_ANNEE_SCOLARITE,$DATE_CANTINE,$MONTANT_CANTINE) {

        global $db;

        $req = $db->fetch('INSERT INTO cantine (ID_ELEVE,ID_MOIS,ID_ANNEE_SCOLARITE,DATE_CANTINE,MONTANT_CANTINE) VALUES (?,?,?,?,?)', [$ID_ELEVE,$ID_MOIS,$ID_ANNEE_SCOLARITE,$DATE_CANTINE,$MONTANT_CANTINE], false);
        return $req;

    }

    

        static function LISTE_CANTINE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `mere` ORDER BY ID_ELEVE,ID_MOIS DESC', [], true);
        return $req;

    }

    static function LISTE_CANTINE_ANNEE_EN_COURS() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, mois, cantine,annee_scolaire , section where section.ID_SECTION = eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [], true);
        return $req;

    }



    static function LISTE_CANTINE_ANNEE_EN_COURS_TOTAL() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) as total FROM eleve, mois, cantine,annee_scolaire, section where section.ID_SECTION = eleve.ID_SECTION AND eleve.ID_SECTION >= 4 AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [], true);
        return $req;

    }

    static function LISTE_CANTINE_ANNEE_EN_COURS_TOTAL_MATERNELLE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) as total FROM eleve, mois, cantine,annee_scolaire, section where section.ID_SECTION = eleve.ID_SECTION AND eleve.ID_SECTION <= 3 AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [], true);
        return $req;

    }

    static function LISTE_CANTINE_PAR_MOIS($ID_ANNEE_SCOLARITE,$ID_MOIS,$ID_SECTION) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, mois, cantine,annee_scolaire, section where section.ID_SECTION = eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND cantine.ID_ANNEE_SCOLARITE = ? AND cantine.ID_MOIS = ? AND eleve.ID_SECTION = ? ', [$ID_ANNEE_SCOLARITE, $ID_MOIS, $ID_SECTION], true);
        return $req;

    }

    static function LISTE_CANTINE_PAR_MOIS_TOTAL($ID_ANNEE_SCOLARITE, $ID_MOIS, $ID_SECTION) {

        global $db;

        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) AS total FROM eleve, mois, cantine,annee_scolaire, section where section.ID_SECTION = eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND cantine.ID_ANNEE_SCOLARITE = ? AND cantine.ID_MOIS = ? AND eleve.ID_SECTION = ? AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [$ID_ANNEE_SCOLARITE, $ID_MOIS, $ID_SECTION], true);
        return $req;

    }

    static function LISTE_CANTINE_PAR_MOIS_TOUS($ID_ANNEE_SCOLARITE, $ID_MOIS) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, mois, cantine,annee_scolaire , section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND cantine.ID_ANNEE_SCOLARITE = ? AND cantine.ID_MOIS = ? AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [$ID_ANNEE_SCOLARITE, $ID_MOIS], true);
        return $req;

    }

    static function LISTE_CANTINE_PAR_MOIS_TOUS_TOTAL($ID_ANNEE_SCOLARITE, $ID_MOIS) {

        global $db;

        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) AS total FROM eleve, mois, cantine,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND cantine.ID_ANNEE_SCOLARITE = ? AND cantine.ID_MOIS = ? AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS', [$ID_ANNEE_SCOLARITE, $ID_MOIS], true);
        return $req;

    }

    static function RECHERCHE_PAIEMENT_CANTINE($date_debut,$date_fin,$ID_ANNEE_SCOLARITE,$id_section) 

    {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $ID_ANNEE_SCOLARITE = $_POST['id_annee'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT * FROM  eleve, mois, cantine,annee_scolaire,section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE  AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND DATE_CANTINE BETWEEN ? AND ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ? AND eleve.ID_SECTION = ? ORDER BY DATE_CANTINE  desc ', [$date_debut,$date_fin,$ID_ANNEE_SCOLARITE,$id_section], true);
       return $req ;
    }

    static function RECHERCHE_PAIEMENT_CANTINE_TOTAL($date_debut,$date_fin,$ID_ANNEE_SCOLARITE,$id_section) 

    {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $ID_ANNEE_SCOLARITE = $_POST['id_annee'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) AS total FROM  eleve, mois, cantine,annee_scolaire,section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE  AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND DATE_CANTINE BETWEEN ? AND ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?  AND eleve.ID_SECTION = ? ORDER BY DATE_CANTINE  desc ', [$date_debut,$date_fin,$ID_ANNEE_SCOLARITE,$id_section], true);
       return $req ;
    }
    static function RECHERCHE_PAIEMENT_CANTINE_TOUS($date_debut,$date_fin,$ID_ANNEE_SCOLARITE) 

    {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $ID_ANNEE_SCOLARITE = $_POST['id_annee'];
        $req = $db->fetch('SELECT * FROM  eleve, mois, cantine,annee_scolaire,section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE  AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND DATE_CANTINE BETWEEN ? AND ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?  ORDER BY DATE_CANTINE  desc ', [$date_debut,$date_fin,$ID_ANNEE_SCOLARITE], true);
       return $req ;
    }

    static function RECHERCHE_PAIEMENT_CANTINE_TOUS_TOTAL($date_debut,$date_fin,$ID_ANNEE_SCOLARITE) 

    {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $ID_ANNEE_SCOLARITE = $_POST['id_annee'];
        $req = $db->fetch('SELECT SUM(MONTANT_CANTINE) AS total FROM  eleve, mois, cantine,annee_scolaire,section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE  AND eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND DATE_CANTINE BETWEEN ? AND ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?  ORDER BY DATE_CANTINE  desc ', [$date_debut,$date_fin,$ID_ANNEE_SCOLARITE], true);
       return $req ;
    }

    static function LISTE_MOIS() 
    {

        global $db;

        $req = $db->fetch('SELECT * FROM `mois`', [], true);
        return $req;

    }

    static function LISTE_CANTINE_ELEVE($ID_ELEVE) {

        global $db;

        $annee= anneescolaire();
        $req = $db->fetch('SELECT * FROM eleve, mois, cantine,annee_scolaire where  annee_scolaire.ID_ANNEE_SCOLARITE=cantine.ID_ANNEE_SCOLARITE AND  eleve.ID_ELEVE=cantine.ID_ELEVE AND mois.ID_MOIS=cantine.ID_MOIS AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"  AND eleve.ID_ELEVE= ?', [$ID_ELEVE], true);
        return $req;

    }

     //Supprimer un utilisateur de la bd
     static function deleteOneCantine($ID_CANTINE)
     {
         global $db;
 
         $id = str_secur($ID_CANTINE);
 
         $req = $db->fetch('
             DELETE 
             FROM cantine  
             WHERE ID_CANTINE = ?
             ',
             [$ID_CANTINE], false);
         $data = $req;
         return $data;
     }



   //recherche avec CODE_ASSOCIATION
   static function GET_BY_ID_CANTINE($ID_CANTINE){

   global $db;
    $req = $db->fetch('SELECT * FROM mere WHERE ID_CANTINE = ?', [$ID_CANTINE], false);
    return $req;

}

     
    // MODIFICATION
    static function MODIF_CANTINE($ID_MOIS,$DATE_CANTINE,$MONTANT_CANTINE,$ID_CANTINE)
    {
        global $db;

        
           $reqProduct = $db->fetch('
                UPDATE `cantine` SET `ID_MOIS` = ? , `DATE_CANTINE` = ?, `MONTANT_CANTINE` = ?  WHERE `cantine`.`ID_CANTINE` = ?',[$ID_MOIS,$DATE_CANTINE,$MONTANT_CANTINE,$ID_CANTINE], false);

            return $reqProduct;

    }

   
}
