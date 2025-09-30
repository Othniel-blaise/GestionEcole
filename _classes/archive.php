<?php

/**
 * 
 */
class archive
{
    public $ID_ELEVE;
    public $MATRICULE_ELEVE;
    PUBLIC $NOM;
    public $PRENOM;
    PUBLIC $DATE_NAISSANCE;
    public $LIEU_NAISSANCE;
    PUBLIC $SEXE;
    public $NATIONALITE;
    public $PREMIERE_ENTREE;
    PUBLIC $RESIDENCE;
    PUBLIC $PHOTO;
    function __construct($ID_ELEVE)
    {
        global $db;

        $ID_ELEVE = str_secur($ID_ELEVE);

        $req = $db->fetch('SELECT * FROM eleve WHERE ID_ELEVE = ?', [$ID_ELEVE], false);
        $data = $req;

        $this->ID_ELEVE = $ID_ELEVE;
        $this->MATRICULE_ELEVE = $data['MATRICULE_ELEVE'];
        $this->NOM = $data['NOM'];
        $this->PRENOM = $data['PRENOM'];
        $this->DATE_NAISSANCE = $data['DATE_NAISSANCE'];
        $this->LIEU_NAISSANCE = $data['LIEU_NAISSANCE'];
        $this->SEXE = $data['SEXE'];
        $this->NATIONALITE = $data['NATIONALITE'];
        $this->PREMIERE_ENTREE = $data['PREMIERE_ENTREE'];
        $this->RESIDENCE = $data['RESIDENCE'];
        $this->PHOTO = $data['PHOTO'];
        $this->DATE_ENTREE = $data['DATE_ENTREE'];
        $this->DATE_DEPART = $data['DATE_DEPART'];
        
        
    }

       static function AJOUT_ELEVE($MATRICULE_ELEVE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$SEXE,$NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$PHOTO,$DATE_ENTREE,$DATE_DEPART) {

        global $db;

        $req = $db->fetch('INSERT INTO archive (MATRICULE_ELEVE,NOM,PRENOM,DATE_NAISSANCE,LIEU_NAISSANCE,
        SEXE,NATIONALITE, PREMIERE_ENTREE,RESIDENCE,PHOTO,DATE_ENTREE,DATE_DEPART) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)', [$MATRICULE_ELEVE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$SEXE,$NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$PHOTO,$DATE_ENTREE,$DATE_DEPART], false);
        return $req;

    }

    

        static function LISTE_ELEVE() {

        global $db;
        $req = $db->fetch('SELECT * FROM `archive`  ORDER BY NOM , PRENOM DESC', [], true);
        return $req;

    }

    static function LISTE_ELEVE_TOUS() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `archive`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function INFO_ELEVE($ID_ELEVE) {

        global $db;

        $req = $db->fetch('SELECT * FROM pere,mere,eleve,section  where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_PERE=pere.ID_PERE AND eleve.ID_MERE=mere.ID_MERE
        AND eleve.ID_ELEVE= ?' , [$ID_ELEVE], true);
        return $req;

    }

    static function SECTION_ELEVE($ID_ELEVE) {

        global $db;

        $req = $db->fetch('SELECT section.ID_SECTION FROM eleve,section  where eleve.ID_SECTION=section.ID_SECTION
        AND eleve.ID_ELEVE= ?' , [$ID_ELEVE], true);
        return $req;

    }


    static function PAIEMENT_PETITE_SECTION() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_MOYENNE_SECTION() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_GRANDE_SECTION() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function NOMBRE_FILLE_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

     //Supprimer un utilisateur de la bd
     static function deleteOneEleve($ID_ELEVE)
     {
         global $db;
 
         $ID_ELEVE = str_secur($ID_ELEVE);
 
         $req = $db->fetch('
             DELETE 
             FROM eleve  
             WHERE ID_ELEVE = ?
             ',
             [$ID_ELEVE], false);
         $data = $req;
         return $data;
     }





   //recherche avec CODE_ASSOCIATION
   static function GET_BY_ID_MERE($ID_MERE){

   global $db;
    $req = $db->fetch('SELECT * FROM mere WHERE ID_MERE = ?', [$ID_MERE], false);
    return $req;

}

static function MODIFICATION_ELEVE($NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$RESIDENCE,$ID_ELEVE)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `archive` SET `NOM` = ?,`PRENOM` = ?, `DATE_NAISSANCE` = ?, `LIEU_NAISSANCE` = ?, `SEXE` = ?, `NATIONALITE` = ?,`PREMIERE_ENTREE` = ?, `RESIDENCE` = ? WHERE `archive`.`ID_ELEVE` = ?',[$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$RESIDENCE,$ID_ELEVE], false);

        return $reqProduct;

}



static function REISCRIPTION($ID_SECTION,$ID_ANNEE_SCOLARITE,$ID_ELEVE)
{
    global $db;

    $ID_ELEVE = str_secur($ID_ELEVE);

    $curent = new eleve($ID_ELEVE);

    if (($curent->ID_ELEVE != null) )
    {
       $reqProduct = $db->fetch('
            UPDATE `eleve` SET `ID_SECTION` = ?,`ID_ANNEE_SCOLARITE` = ? WHERE `eleve`.`ID_ELEVE` = ?',[$ID_SECTION,$ID_ANNEE_SCOLARITE,$ID_ELEVE], false);

        return $reqProduct;

    }

}

static function updateElevePhoto($PHOTO,$ID_ELEVE)
{
    global $db;

    $ID_ELEVE = str_secur($ID_ELEVE);

    $curent = new eleve($ID_ELEVE);

    if (($curent->ID_ELEVE != null) )
    {
       $reqProduct = $db->fetch('
            UPDATE `archive` SET `PHOTO` = ? WHERE `archive`.`ID_ELEVE` = ?',[$PHOTO,$ID_ELEVE], false);

        return $reqProduct;

    }

}
static function MODIF_DATE_DEPART($DATE_DEPART,$ID_ELEVE)
{
    global $db;

    $ID_ELEVE = str_secur($ID_ELEVE);

    $curent = new archive($ID_ELEVE);

    if (($curent->ID_ELEVE != null) )
    {
       $reqProduct = $db->fetch('
            UPDATE `archive` SET `DATE_DEPART` = ? WHERE `archive`.`ID_ELEVE` = ?',[$DATE_DEPART,$ID_ELEVE], false);

        return $reqProduct;

    }

}


    // MODIFICATION D'UN ELEVE


}