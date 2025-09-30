<?php

/**
 * 
 */
class eleve
{
    public $ID_ELEVE;
    PUBLIC $ID_SECTION;
    public $ID_MERE;
    PUBLIC $ID_PERE;
    public $ID_ANNEE_SCOLARITE;
    public $MATRICULE_ELEVE;
    public $MATRICULE_ECOLE;
    PUBLIC $NOM;
    public $PRENOM;
    PUBLIC $DATE_NAISSANCE;
    public $LIEU_NAISSANCE;
    public $NUMERO_ACTE;
    PUBLIC $SEXE;
    public $NATIONALITE;
    public $PREMIERE_ENTREE;
    PUBLIC $RESIDENCE;
    PUBLIC $PHOTO;
    PUBLIC $NATION_ETRAN;
    PUBLIC $EL_VILLA;
    PUBLIC $SALLE;
    function __construct($ID_ELEVE)
    {
        global $db;

        $ID_ELEVE = str_secur($ID_ELEVE);

        $req = $db->fetch('SELECT * FROM eleve WHERE ID_ELEVE = ?', [$ID_ELEVE], false);
        $data = $req;

        $this->ID_ELEVE = $ID_ELEVE;
        $this->ID_SECTION = $data['ID_SECTION'];
        $this->ID_MERE = $data['ID_MERE'];
        $this->ID_PERE = $data['ID_PERE'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->MATRICULE_ELEVE = $data['MATRICULE_ELEVE'];
        $this->MATRICULE_ECOLE = $data['MATRICULE_ECOLE'];
        $this->NOM = $data['NOM'];
        $this->PRENOM = $data['PRENOM'];
        $this->DATE_NAISSANCE = $data['DATE_NAISSANCE'];
        $this->LIEU_NAISSANCE = $data['LIEU_NAISSANCE'];
        $this->NUMERO_ACTE = $data['NUMERO_ACTE'];
        $this->SEXE = $data['SEXE'];
        $this->NATIONALITE = $data['NATIONALITE'];
        $this->PREMIERE_ENTREE = $data['PREMIERE_ENTREE'];
        $this->RESIDENCE = $data['RESIDENCE'];
        $this->EL_VILLA = $data['EL_VILLA'];
        $this->PHOTO = $data['PHOTO'];
        $this->NATION_ETRAN = $data['NATION_ETRAN'];
        $this->SALLE = $data['SALLE'];
        
        
    }

       static function AJOUT_ELEVE($ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$PHOTO,$NATION_ETRAN,$STATUT,$SALLE) {

        global $db;

        $req = $db->fetch('INSERT INTO eleve (ID_SECTION,ID_MERE,ID_PERE,ID_ANNEE_SCOLARITE,MATRICULE_ELEVE,MATRICULE_ECOLE,NOM,PRENOM,DATE_NAISSANCE,LIEU_NAISSANCE,NUMERO_ACTE,
        SEXE,NATIONALITE, PREMIERE_ENTREE,RESIDENCE,PHOTO,NATION_ETRAN,STATUT,SALLE) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [$ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$PHOTO,$NATION_ETRAN,$STATUT,$SALLE], false);
        return $req;

    }

    

        static function LISTE_ELEVE() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY LIBELLE_ANNEE_SCOLAIRE DESC', [], true);
        return $req;

    }

    static function MODIF_STATUT($STATUT,$ID_ELEVE)
    {
        global $db;
    
           $reqProduct = $db->fetch('
                UPDATE `eleve` SET `STATUT` = ? WHERE ID_ELEVE= ? ',[$STATUT,$ID_ELEVE], false);
    
            return $reqProduct;
    
    }

    static function LISTE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `eleve` ORDER BY NOM,PRENOM DESC', [], true);
        return $req;

    }

    static function LISTE_ELEVE_TOUS() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND STATUT = 0 ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function LISTE_ELEVE_TOUS_ARCHIVE() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND STATUT = 1 ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

static function NOMBRE_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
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

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_MOYENNE_SECTION() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_GRANDE_SECTION() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }
    static function PAIEMENT_CP1() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;
        
    }
    static function PAIEMENT_CP2() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_CE1() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }
    static function PAIEMENT_CE2() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_CM1() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    static function PAIEMENT_CM2() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire where eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY eleve.NOM,eleve.PRENOM ASC', [], true);
        return $req;

    }

    //PETITE SECTION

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

    static function NOMBRE_GARCON_IVOIRIEN_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_PETITE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 1 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    //MOYENNE SECTION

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

    static function NOMBRE_GARCON_IVOIRIEN_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_MOYENNE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 2 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }



    //GRANDE SECTION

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

    static function NOMBRE_GARCON_IVOIRIEN_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_GRANDE() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 3 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    
    //CP1

    static function NOMBRE_FILLE_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_IVOIRIEN_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_CP1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 4 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    //CP2
    static function NOMBRE_FILLE_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_IVOIRIEN_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_CP2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 5 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    //CE1

    static function NOMBRE_FILLE_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6  AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }
    static function NOMBRE_GARCON_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }
    
    static function NOMBRE_GARCON_IVOIRIEN_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }
    
    static function NOMBRE_GARCON_ETRANGER_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }
    
    static function NOMBRE_FILLE_IVOIRIEN_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }
    
    static function NOMBRE_FILLE_ETRANGER_CE1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 6 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;
    
    
    }

    //CE2

    static function NOMBRE_FILLE_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_IVOIRIEN_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_CE2() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 7 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    //CM1

    static function NOMBRE_FILLE_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }
    static function NOMBRE_GARCON_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_IVOIRIEN_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_GARCON_ETRANGER_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_IVOIRIEN_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }

    static function NOMBRE_FILLE_ETRANGER_CM1() {
        global $db;
        $annee= anneescolaire();
        $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 8 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
        return $req;


    }


//CM2

static function NOMBRE_FILLE_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9  AND SEXE="F" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
    return $req;


}
static function NOMBRE_GARCON_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND SEXE="M" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
    return $req;


}

static function NOMBRE_GARCON_IVOIRIEN_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND SEXE="M" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
    return $req;


}

static function NOMBRE_GARCON_ETRANGER_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND SEXE="M" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
    return $req;


}

static function NOMBRE_FILLE_IVOIRIEN_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND SEXE="F" AND NATIONALITE= "Ivoirienne" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
    return $req;


}

static function NOMBRE_FILLE_ETRANGER_CM2() {
    global $db;
    $annee= anneescolaire();
    $req = $db->fetch('SELECT COUNT(ID_ELEVE) AS nombre FROM eleve, section,annee_scolaire WHERE eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND section.ID_SECTION = 9 AND SEXE="F" AND NATIONALITE= "Etrangère" AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'"', [], true);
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

static function MODIFICATION_ELEVET($ID_SECTION, $ID_ANNEE_SCOLARITE, $MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$NATION_ETRAN,$RESIDENCE,$ID_ELEVE)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `eleve` SET `ID_SECTION` = ?,`ID_ANNEE_SCOLARITE` = ?, `MATRICULE_ELEVE` = ?,`MATRICULE_ECOLE` = ?,`NOM` = ?,`PRENOM` = ?, `DATE_NAISSANCE` = ?, `LIEU_NAISSANCE` = ?, `NUMERO_ACTE` = ?, `SEXE` = ?, `NATIONALITE` = ?,`PREMIERE_ENTREE` = ?,`NATION_ETRAN` = ?, `RESIDENCE` = ?  WHERE `eleve`.`ID_ELEVE` = ?',[$ID_SECTION, $ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$NATION_ETRAN,$RESIDENCE,$ID_ELEVE], false);

        return $reqProduct;

}

static function MODIFICATION_ELEVE($ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE, $MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$NATION_ETRAN,$RESIDENCE,$SALLE,$ID_ELEVE)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `eleve` SET `ID_SECTION` = ?,`ID_MERE` = ?,`ID_PERE` = ?,`ID_ANNEE_SCOLARITE` = ?, `MATRICULE_ELEVE` = ?,`MATRICULE_ECOLE` = ?,`NOM` = ?,`PRENOM` = ?, `DATE_NAISSANCE` = ?, `LIEU_NAISSANCE` = ?, `NUMERO_ACTE` = ?, `SEXE` = ?, `NATIONALITE` = ?,`PREMIERE_ENTREE` = ?,`NATION_ETRAN` = ?, `RESIDENCE` = ?, `SALLE` = ?  WHERE `eleve`.`ID_ELEVE` = ?',[$ID_SECTION, $ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,$NATIONALITE,$PREMIERE_ENTREE,$NATION_ETRAN,$RESIDENCE,$SALLE,$ID_ELEVE], false);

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

       $reqProduct = $db->fetch('
        UPDATE `eleve` SET `PHOTO` = ? WHERE `eleve`.`ID_ELEVE` = ?',[$PHOTO,$ID_ELEVE], false);

        return $reqProduct;

}



}