<?php

/**
 * 
 */
class prime
{
    public $ID_PRIME;
    public $ID_ENS;
    public $ID_ANNEE_SCOLARITE;
    public $MONTANT_PRIME;
    public $DATE_PRIME;
    public $INFO;
    public function __construct($ID_PRIME)
    {
        global $db;

        $ID_PRIME = str_secur($ID_PRIME);

        $req = $db->fetch('SELECT * FROM prime WHERE ID_PRIME = ?', [$ID_PRIME], false);
        $data = $req;

        $this->ID_PRIME = $ID_PRIME;
        $this->ID_ENS = $data['ID_ENS'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->MONTANT_PRIME = $data['MONTANT_PRIME'];
        $this->DATE_PRIME = $data['DATE_PRIME'];
        $this->INFO = $data['INFO'];
    }

       public static function AJOUT_PRIME($ID_ENS,$ID_ANNEE_SCOLARITE,$MONTANT_PRIME,$DATE_PRIME,$INFO)
       {
           global $db;

           $req = $db->fetch('INSERT INTO prime (ID_ENS,ID_ANNEE_SCOLARITE,MONTANT_PRIME,DATE_PRIME,INFO) VALUES (?,?,?,?,?)', [$ID_ENS,$ID_ANNEE_SCOLARITE,$MONTANT_PRIME,$DATE_PRIME,$INFO], false);
           return $req;
       }

       static function LISTE_PRIME_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM enseignant, prime ,annee_scolaire where prime.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=prime.ID_ENS AND  enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_PRIME_ENSEI($ID_ENS) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_PRIME) as prime FROM enseignant, prime ,annee_scolaire where prime.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=prime.ID_ENS AND  enseignant.ID_ENS = ?', [$ID_ENS], true);
        return $req;

    }

    static function TOTAL_PRIME() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_PRIME) as prime FROM enseignant, prime ,annee_scolaire where prime.ID_ANNEE_SCOLARITE = annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE =  "'.$annee.'" AND enseignant.ID_ENS=prime.ID_ENS', [], true);
        return $req;

    }

    static function RECHERCHE_PRIME_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT * FROM enseignant, prime,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=prime.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=prime.ID_ENS AND DATE_PRIME BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function TOTAL_RECHERCHE_PRIME_DATE($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT SUM(MONTANT_PRIME) as total FROM enseignant, prime,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=prime.ID_ANNEE_SCOLARITE  AND enseignant.ID_ENS=prime.ID_ENS AND DATE_PRIME BETWEEN ? AND ?', [$date_debut,$date_fin], true);
       return $req ;
    }

    static function deleteOnePrime($ID_PRIME)
    {
        global $db;

        $ID_PRIME = str_secur($ID_PRIME);

        $req = $db->fetch('
            DELETE 
            FROM prime  
            WHERE ID_PRIME = ?
            ',
            [$ID_PRIME], false);
        $data = $req;
        return $data;
    } 

    static function MODIFICATION_PRIME($ID_ANNEE_SCOLARITE,$MONTANT_PRIME , $DATE_PRIME, $INFO,$ID_PRIME)
    {
        global $db;
    
           $reqProduct = $db->fetch(" UPDATE prime SET ID_ANNEE_SCOLARITE   = ?, MONTANT_PRIME  = ?,DATE_PRIME = ?, INFO = ?  WHERE prime.ID_PRIME = ?",[$ID_ANNEE_SCOLARITE,$MONTANT_PRIME , $DATE_PRIME, $INFO,$ID_PRIME], false);
    
            return $reqProduct;
    
    }
}