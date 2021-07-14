<?php

/**
 * 
 */
class Association
{
    public $CODE_ASSOCIATION;
    PUBLIC $CODE_TYPE_ASSOCIATION;
    public $CODE_STATUT;
    PUBLIC $CODE_GENRE;
    public $CODE_LOCALITE;
    PUBLIC $NOM_ASSOCIATION;
    public $SIGLE_ASSOCIATION;
    PUBLIC $DATE_CREATION;
    public $NUM_RECEPISE;
    PUBLIC $NUM_DACPH;
    public $NB_ADHERENT;
    PUBLIC $OBJECTIF;
    public $FINANCEMENT;
    PUBLIC $ACTIVITE_PHARE;
    public $RAISON_SOCIALE;
    
    function __construct($CODE_ASSOCIATION)
    {
        global $db;

        $CODE_ASSOCIATION = str_secur($CODE_ASSOCIATION);

        $req = $db->fetch('SELECT * FROM ASSOCIATION WHERE CODE_ASSOCIATION = ?', [$CODE_ASSOCIATION], false);
        $data = $req;

        $this->CODE_ASSOCIATION = $CODE_ASSOCIATION;
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        $this->CODE_ASSOCIATION = $data['CODE_TYPE_ASSOCIATION'];
        $this->CODE_ASSOCIATION = $data['CODE_STATUT'];
        $this->CODE_ASSOCIATION = $data['CODE_GENRE'];
        $this->CODE_ASSOCIATION = $data['CODE_LOCALITE'];
        $this->CODE_ASSOCIATION = $data['NOM_ASSOCIATION'];
        $this->CODE_ASSOCIATION = $data['SIGLE_ASSOCIATION'];
        $this->CODE_ASSOCIATION = $data['DATE_CREATION'];
        $this->CODE_ASSOCIATION = $data['NUM_RECEPISE'];
        $this->CODE_ASSOCIATION = $data['NUM_DACPH'];
        $this->CODE_ASSOCIATION = $data['NB_ADHERENT'];
        $this->CODE_ASSOCIATION = $data['OBJECTIF'];
        $this->CODE_ASSOCIATION = $data['FINANCEMENT'];
        $this->CODE_ASSOCIATION = $data['ACTIVITE_PHARE'];
        $this->CODE_ASSOCIATION = $data['RAISON_SOCIALE'];
        
        
    }

       static function AJOUT_ASSOCIATION($CODE_ASSOCIATION ,$CODE_TYPE_ASSOCIATION,$CODE_STATUT,$CODE_GENRE,$CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NUM_DACPH,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE) {

        global $db;

        $req = $db->fetch('INSERT INTO ASSOCIATION (CODE_ASSOCIATION ,CODE_TYPE_ASSOCIATION,CODE_STATUT,CODE_GENRE,CODE_LOCALITE,NOM_ASSOCIATION,SIGLE_ASSOCIATION,DATE_CREATION,NUM_RECEPISE,NUM_DACPH,NB_ADHERENT,OBJECTIF,FINANCEMENT,ACTIVITE_PHARE,RAISON_SOCIALE) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [$CODE_ASSOCIATION ,$CODE_TYPE_ASSOCIATION,$CODE_STATUT,$CODE_GENRE,$CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NUM_DACPH,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE], false);
        return $req;

    }

        static function LISTE_ASSOCIATION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `ASSOCIATION`', [], true);
        return $req;

    }

    static function LISTE_ASSOCIATION_ONG() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, type_association WHERE type_association.CODE_TYPE_ASSOCIATION=association.CODE_TYPE_ASSOCIATION AND LIBELLE_TYPE_ASSOCIATION ="ONG"', [], true);
        return $req;
        

    }

    static function NOMBRE_ENREGISTREMENT_MUTUELLE() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, type_association WHERE type_association.CODE_TYPE_ASSOCIATION=association.CODE_TYPE_ASSOCIATION AND LIBELLE_TYPE_ASSOCIATION ="MUTUELLE"', [], true);
        return $req;


    }


    static function LISTE_ASSOCIATION_MUTUELLE() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, type_association WHERE type_association.CODE_TYPE_ASSOCIATION=association.CODE_TYPE_ASSOCIATION AND LIBELLE_TYPE_ASSOCIATION ="MUTUELLE"', [], true);
        return $req;
        

    }

    static function NOMBRE_ENREGISTREMENT_ONG() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, type_association WHERE type_association.CODE_TYPE_ASSOCIATION=association.CODE_TYPE_ASSOCIATION AND LIBELLE_TYPE_ASSOCIATION ="ONG"', [], true);
        return $req;


    }



    static function LISTE_ASSOCIATION_MIXTE() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, genre WHERE genre.code_genre=association.code_genre AND LIBELLE_GENRE ="MIXTE"', [], true);
        return $req;
        

    }

    static function NOMBRE_ENREGISTREMENT_MIXTE() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, genre WHERE genre.code_genre=association.code_genre AND LIBELLE_GENRE ="MIXTE"', [], true);
        return $req;


    }
    static function LISTE_ASSOCIATION_SOCIAL() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, intervenir, domaine WHERE association.CODE_ASSOCIATION=intervenir.CODE_ASSOCIATION AND domaine.CODE_DOMAINE=intervenir.CODE_DOMAINE AND domaine.LIBELLE_DOMAINE="SOCIAL"', [], true);
        return $req;
        

    }

    static function NOMBRE_ENREGISTREMENT_SOCIAL() {
        global $db;

        $req = $db->fetch('SELECT COUNT(ASSOCIATION.CODE_ASSOCIATION) AS nombre FROM association, intervenir, domaine WHERE association.CODE_ASSOCIATION=intervenir.CODE_ASSOCIATION AND domaine.CODE_DOMAINE=intervenir.CODE_DOMAINE AND LIBELLE_DOMAINE ="SOCIAL"', [], true);
        return $req;


    }

    static function LISTE_ASSOCIATION_FEMININE() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, genre WHERE genre.code_genre=association.code_genre AND LIBELLE_GENRE ="FEMININ"', [], true);
        return $req;
        

    }

    static function NOMBRE_ENREGISTREMENT_FEMININE() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, genre WHERE genre.code_genre=association.code_genre AND LIBELLE_GENRE ="FEMININ"', [], true);
        return $req;


    }
    //nombre d'enregistrement
    static function NOMBRE_ENREGISTREMENT() {
        global $db;

        $req = $db->fetch("SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM ASSOCIATION", [], true);
        return $req;


    }

    //recherche par domaine

    static function getbydomaine($CODE_DOMAINE) {

        global $db;
        $CODE_DOMAINE = str_secur($CODE_DOMAINE);

        $req = $db->fetch('SELECT association.nom_association as association, bureau_executif.nom_membre as bureau_executif, bureau_executif.contact as bureau_executif', [$CODE_DOMAINE], false);
        return $req;
    }

    //nombre d'association
    static function nombreAssociation() {
        global $db;

        $req = $db->fetch("SELECT COUNT(CODE_ASSOCIATION) AS nbrAssociation FROM association", [], true);
        return $req;


    }

    
    // VERIFICATION DACPH
static function VERIFICATION_DACPH($dacph) {

    global $db;
    $dacph = str_secur($dacph);

    $req = $db->fetch('SELECT * FROM association WHERE NUM_DACPH = ?', [$dacph], false);
    return $req;
}

    static function SUPPRIMER_ASSOCIATION($CODE_ASSOCIATION)
    {
        global $db;

        $CODE_ASSOCIATION = str_secur($CODE_ASSOCIATION);

        $req = $db->fetch('
            DELETE 
            FROM ASSOCIATION  
            WHERE CODE_ASSOCIATION= ?
            ',
            [$CODE_ASSOCIATION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_ASSOCIATION($CODE_TYPE_ASSOCIATION,$CODE_STATUT,$CODE_GENRE,$CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NUM_DACPH,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE)
    {
        global $db;

        $CODE_ASSOCIATION = str_secur($CODE_ASSOCIATION);
        $LIBELLE_DOMAINE = str_secur($LIBELLE_DOMAINE);
        $curentASSOCIATION = new DOMAINE($CODE_ASSOCIATION);

        if (($curentASSOCIATION->CODE_ASSOCIATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `DOMAINE` SET `CODE_DOMAINE` = ?, `LIBELLE_DOMAINE` = ? WHERE `DOMAINE`.`CODE_DOMAINE` = ?',[$LIBELLE_DOMAINE,], false);

            return $reqProduct;

        }else
        {
            echo 'DOMAINE INEXISTANT';
        }

    }
}