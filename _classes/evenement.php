<?php

/**
 * 
 */
class evenement
{
    public $ID_EVE;
    PUBLIC $ID_TYPE_EVE;
    public $ID_ANNEE_SCOLARITE;
    PUBLIC $DATE_INSCRIPTION;
    public $MONTANT_EVE;
    function __construct($ID_EVE)
    {
        global $db;

        $ID_EVE = str_secur($ID_EVE);

        $req = $db->fetch('SELECT * FROM evenement, eleve WHERE ID_EVE = ? AND eleve.ID_ELEVE=evenement.ID_ELEVE', [$ID_EVE], false);
        $data = $req;

        $this->ID_EVE = $ID_EVE;
        $this->NOM = $data['NOM'];
        $this->PRENOM = $data['PRENOM'];
        $this->ID_TYPE_EVE = $data['ID_TYPE_EVE'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->DATE_INSCRIPTION = $data['DATE_INSCRIPTION'];
        $this->MONTANT_EVE = $data['MONTANT_EVE'];
    

        
    }



       static function AJOUT_EVENEMENT($ID_ELEVE,$ID_TYPE_EVE,$ID_ANNEE_SCOLARITE,$DATE_INSCRIPTION,$MONTANT_EVE) {

        global $db;

        $req = $db->fetch('INSERT INTO evenement (ID_ELEVE, ID_TYPE_EVE,ID_ANNEE_SCOLARITE,DATE_INSCRIPTION,MONTANT_EVE) VALUES (?,?,?,?,?)', [$ID_ELEVE,$ID_TYPE_EVE,$ID_ANNEE_SCOLARITE,$DATE_INSCRIPTION,$MONTANT_EVE], false);
        return $req;

    }

    static function VERSEMENT_EVENEMENT() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,annee_scolaire, section where section.ID_SECTION= eleve.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [], true);
        return $req;

    }

    static function VERIFICATION_EVENEMENT_AJOUR($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,section, annee_scolaire where eleve.ID_ELEVE=evenement.ID_ELEVE AND evenement.MONTANT_EVE >= ? AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND section.ID_SECTION = ? AND type_evenement.ID_TYPE_EVE = ? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_EVENEMENT_AJOUR_SOMME($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,section, annee_scolaire where eleve.ID_ELEVE=evenement.ID_ELEVE AND evenement.MONTANT_EVE >= ? AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND section.ID_SECTION = ? AND type_evenement.ID_TYPE_EVE = ? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_EVENEMENT_RELIQUAT($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,section, annee_scolaire, mere, pere where mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_ELEVE=evenement.ID_ELEVE AND evenement.MONTANT_EVE < ?
        AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_evenement.ID_TYPE_EVE=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_EVENEMENT_RELIQUAT_SOMME($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,section, annee_scolaire, mere, pere where mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_ELEVE=evenement.ID_ELEVE AND evenement.MONTANT_EVE < ?
        AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_evenement.ID_TYPE_EVE=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }


    static function DEFAUT_EVENEMENT($ID_SECTION1,$ID_ANNEE_SCOLARITE1,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT NOM,PRENOM,DATE_NAISSANCE,SEXE,PER_NOM, PER_PRENOM,PER_CONTACT,MER_NOM, MER_PRENOM,MER_CONTACT FROM eleve,mere, section, annee_scolaire,pere where  mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_SECTION=section.ID_SECTION and eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND  section.ID_SECTION =? AND  annee_scolaire.ID_ANNEE_SCOLARITE = ? EXCEPT SELECT eleve.NOM,eleve.PRENOM,eleve.DATE_NAISSANCE,eleve.SEXE, PER_NOM, PER_PRENOM,PER_CONTACT,MER_NOM, MER_PRENOM,MER_CONTACT FROM eleve,pere,mere, evenement, type_evenement,section, annee_scolaire where pere.ID_PERE=eleve.ID_PERE AND mere.ID_MERE=eleve.ID_MERE AND eleve.ID_ELEVE=evenement.ID_ELEVE 
        AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_evenement.ID_TYPE_EVE=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_SECTION1,$ID_ANNEE_SCOLARITE1,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

// PAR ANNEE
    
    static function VERSEMENT_EVENEMENT_FRAIS($ID_SECTION,$ID_ANNEE) {

        global $db;
        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 1 AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND annee_scolaire.ID_ANNEE_SCOLARITE = ? AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_SECTION,$ID_ANNEE], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_COUNT_FRAIS($ID_SECTION,$ID_ANNEE) {

        global $db;
        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 1 AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND annee_scolaire.ID_ANNEE_SCOLARITE  = ? AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_SECTION,$ID_ANNEE], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_FOURNITURE($ID_SECTION,$ID_ANNEE) {

        global $db;
        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 2 AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND annee_scolaire.ID_ANNEE_SCOLARITE = ? AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_SECTION,$ID_ANNEE], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_COUNT_FOURNITURE($ID_SECTION,$ID_ANNEE) {

        global $db;
        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 2 AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND annee_scolaire.ID_ANNEE_SCOLARITE  = ? AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_SECTION,$ID_ANNEE], true);
        return $req;

    }

    // FIN
    static function RECHERCHE_PAIEMENT($date_debut,$date_fin,$id_evenement,$id_section) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $id_evenement = $_POST['id_evenement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,section,annee_scolaire where eleve.ID_ELEVE=evenement.ID_ELEVE 
        AND type_evenement.ID_TYPE_EVE =evenement.ID_TYPE_EVE  AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND DATE_INSCRIPTION BETWEEN ? AND ?  AND type_evenement.ID_TYPE_EVE  = ? AND section.ID_SECTION = ? ORDER BY DATE_INSCRIPTION  desc ', [$date_debut,$date_fin,$id_evenement,$id_section], true);
       return $req ;
    }

    static function RECHERCHE_PAIEMENT_COUNT($date_debut,$date_fin,$id_evenement,$id_section) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $id_evenement = $_POST['id_evenement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,section,annee_scolaire where eleve.ID_ELEVE=evenement.ID_ELEVE 
        AND type_evenement.ID_TYPE_EVE =evenement.ID_TYPE_EVE  AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND DATE_INSCRIPTION BETWEEN ? AND ?  AND type_evenement.ID_TYPE_EVE  = ? AND section.ID_SECTION = ? ORDER BY DATE_INSCRIPTION  desc ', [$date_debut,$date_fin,$id_evenement,$id_section], true);
       return $req ;
    }



    static function VERSEMENT_EVENEMENT_ELEVE($ID_ELEVE) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,annee_scolaire where eleve.ID_ELEVE = ? AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE', [$ID_ELEVE], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_FOURNITURE_AN() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 2 AND section.ID_SECTION= eleve.ID_SECTION AND eleve.ID_SECTION >= 4 AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_FOURNITURE_AN_MATERNELLE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 2 AND section.ID_SECTION= eleve.ID_SECTION AND eleve.ID_SECTION <= 3 AND annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_ANNEXE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire , section where paiement.ID_VERSEMENT = 1 AND section.ID_SECTION= eleve.ID_SECTION AND eleve.ID_SECTION >= 4 AND  annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND  type_de_versement.ID_VERSEMENT = paiement.ID_VERSEMENT', [], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_ANNEXE_MATERNELLE() {

        
        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire , section where paiement.ID_VERSEMENT = 1 AND section.ID_SECTION= eleve.ID_SECTION AND eleve.ID_SECTION <= 3 AND  annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND  type_de_versement.ID_VERSEMENT = paiement.ID_VERSEMENT', [], true);
        return $req;

    }
    static function deleteOneEvenement($ID_EVE)
    {
        global $db;

        $ID_EVE = str_secur($ID_EVE);

        $req = $db->fetch('
            DELETE 
            FROM evenement  
            WHERE ID_EVE = ?
            ',
            [$ID_EVE], false);
        $data = $req;
        return $data;
    }


    static function VERSEMENT_EVENEMENT_TYPE($ID_TYPE_EVE,$ID_SECTION) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = ? AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_TYPE_EVE,$ID_SECTION], true);
        return $req;

    }

    static function VERSEMENT_EVENEMENT_COUNT($ID_TYPE_EVE,$ID_SECTION) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = ? AND section.ID_SECTION = ? AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [$ID_TYPE_EVE,$ID_SECTION], true);
        return $req;

    }

    

        static function LISTE_VERSEMENT() {

        global $db;

        $req = $db->fetch('SELECT * FROM `type_de_versement`', [], true);
        return $req;

    }

    static function LISTE_EVENEMENT() {

        global $db;

        $req = $db->fetch('SELECT * FROM `type_evenement`', [], true);
        return $req;

    }


    static function VERSEMENT_EVENEMENT_DROIT_AN() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT Sum(MONTANT_EVE) as total FROM eleve, evenement, type_evenement,annee_scolaire , section where evenement.ID_TYPE_EVE = 1 AND section.ID_SECTION= eleve.ID_SECTION AND  annee_scolaire.ID_ANNEE_SCOLARITE=evenement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=evenement.ID_ELEVE AND  type_evenement.ID_TYPE_EVE=evenement.ID_TYPE_EVE ORDER BY DATE_INSCRIPTION DESC', [], true);
        return $req;

    }

    
    static function MODIF_MONTANT($MONTANT_EVE, $ID_EVE)
    {
        global $db;

        $ID_EVE = str_secur($ID_EVE);

        $curent = new evenement($ID_EVE);

        
           $reqProduct = $db->fetch('
                UPDATE `evenement` SET `MONTANT_EVE` = ? WHERE ID_EVE = ? ',[$MONTANT_EVE, $ID_EVE], false);

            return $reqProduct;

    }


}
