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

   //recherche avec CODE_ASSOCIATION
   static function GET_BY_CODE_ASSOCIATION($CODE_ASSOCIATION){

    global $db;
    $req = $db->fetch('SELECT * FROM `ASSOCIATION` WHERE CODE_ASSOCIATION = ?', [$CODE_ASSOCIATION], false);
    return $req;

}

    static function LISTE_ASSOCIATION_ONG() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, type_association WHERE type_association.CODE_TYPE_ASSOCIATION=association.CODE_TYPE_ASSOCIATION AND LIBELLE_TYPE_ASSOCIATION ="ONG"', [], true);
        return $req;
        

    }

    static function LISTE_ASSOCIATION_DECLAREE() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, statut WHERE statut.CODE_STATUT=association.CODE_STATUT AND LIBELLE_STATUT ="DECLAREE"', [], true);
        return $req;
        

    }
    static function NOMBRE_ENREGISTREMENT_DECLARE() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, statut WHERE statut.CODE_STATUT=association.CODE_STATUT AND LIBELLE_STATUT ="DECLAREE"', [], true);
        return $req;


    }

    static function LISTE_ASSOCIATION_NON_DECLAREE() {

        global $db;

        $req = $db->fetch('SELECT * FROM association, statut WHERE statut.CODE_STATUT=association.CODE_STATUT AND LIBELLE_STATUT ="NON DECLAREE"', [], true);
        return $req;
        

    }
    static function NOMBRE_ENREGISTREMENT_NON_DECLARE() {
        global $db;

        $req = $db->fetch('SELECT COUNT(CODE_ASSOCIATION) AS nombre FROM association, statut WHERE statut.CODE_STATUT=association.CODE_STATUT AND LIBELLE_STATUT ="NON DECLAREE"', [], true);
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

//LISTE PAR DOMAINE
    static function LISTE_ASSOCIATION_DOMAINE() {

        global $db;

        $req = $db->fetch('SELECT association.NOM_ASSOCIATION AS nom, association.num_dacph AS dacph, association.nb_adherent AS adherent, association.activite_phare AS activite, domaine.LIBELLE_DOMAINE as lib_domaine FROM association , intervenir, domaine WHERE intervenir.CODE_DOMAINE=domaine.CODE_DOMAINE AND association.CODE_ASSOCIATION=intervenir.CODE_ASSOCIATION', [], true);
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

        $req = $db->fetch('SELECT * FROM bureau_executif,poste,association,domaine 
        WHERE poste.CODE_POSTE=bureau_executif.CODE_POSTE 
        AND poste.CODE_POSTE = 1 
        AND association.CODE_ASSOCIATION=bureau_executif.CODE_ASSOCIATION 
        AND domaine.CODE_DOMAINE = ?', [$CODE_DOMAINE], false);
        return $req;
    }

        //recherche par domaine

        static function getAssoiationByDomaine($CODE_DOMAINE) {

            global $db;
            $CODE_DOMAINE = str_secur($CODE_DOMAINE);
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre,
            bureau_executif.prenom_membre as prenom,
            bureau_executif.contact_membre as contact, 
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN intervenir ON  intervenir.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE intervenir.CODE_DOMAINE = ? AND poste.code_poste = 1
            ', [$CODE_DOMAINE], true);
        }

        static function getAssoiationByDomaineWithout() {

            global $db;
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.contact_membre as contact, 
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN intervenir ON  intervenir.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE poste.code_poste = 1
            ', [], true);

        }

        //recherche par localité

        static function getAssoiationByLocalite($CODE_LOCALITE) {

            global $db;
            $CODE_LOCALITE = str_secur($CODE_LOCALITE);
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.contact_membre as contact, 
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN localite ON localite.CODE_LOCALITE = association.CODE_LOCALITE
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE association.CODE_LOCALITE = ? AND poste.code_poste = 1
            ', [$CODE_LOCALITE], true);
        }

        static function getAssoiationByLocaliteWithout() {

            global $db;
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.contact_membre as contact, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN localite ON  localite.CODE_LOCALITE = association.CODE_LOCALITE
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE poste.code_poste = 1
            ', [], true);

        }

                //recherche par Type association

        static function getAssoiationByTypeAssociation($CODE_TYPE_ASSOCIATION) {

            global $db;
            $CODE_TYPE_ASSOCIATION = str_secur($CODE_TYPE_ASSOCIATION);
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.contact_membre as contact, 
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN type_association ON type_association.CODE_TYPE_ASSOCIATION = association.CODE_TYPE_ASSOCIATION
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE association.CODE_TYPE_ASSOCIATION = ? AND poste.code_poste = 1
            ', [$CODE_TYPE_ASSOCIATION], true);
        }

        static function getAssoiationByTypeAssociationWithout() {

            global $db;
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.contact_membre as contact, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN type_association ON type_association.CODE_TYPE_ASSOCIATION = association.CODE_TYPE_ASSOCIATION
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            WHERE poste.code_poste = 1
            ', [], true);

        }

        //recherche multiple

        static function getAssoiationByMultiple($CODE_LOCALITE,$CODE_DOMAINE) {

            global $db;
            $CODE_LOCALITE = str_secur($CODE_LOCALITE);
            $CODE_DOMAINE = str_secur($CODE_DOMAINE);
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.contact_membre as contact, 
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN localite ON localite.CODE_LOCALITE = association.CODE_LOCALITE
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            INNER JOIN intervenir ON  intervenir.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            WHERE association.CODE_LOCALITE = ? AND intervenir.CODE_DOMAINE = ? AND poste.code_poste = 1
            ', [$CODE_LOCALITE,$CODE_DOMAINE], true);
        }

        static function getAssoiationByMultipleWithout() {

            global $db;
    
            return $db->fetch('SELECT 
            association.nom_association as association, 
            bureau_executif.nom_membre as membre, 
            bureau_executif.contact_membre as contact, 
            bureau_executif.prenom_membre as prenom,
            bureau_executif.email as mail, 
            association.date_creation as date
            FROM association
            INNER JOIN localite ON localite.CODE_LOCALITE = association.CODE_LOCALITE
            INNER JOIN bureau_executif ON bureau_executif.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            INNER JOIN poste ON bureau_executif.code_poste = poste.code_poste
            INNER JOIN intervenir ON  intervenir.CODE_ASSOCIATION = association.CODE_ASSOCIATION
            WHERE poste.code_poste = 1
            ', [], true);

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