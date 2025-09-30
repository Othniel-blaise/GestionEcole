<?php

/**
 * 
 */
class versement
{
    public $ID_VERSEMENT;
    PUBLIC $LIBELLE_TYPE_VERSEMENT;
    function __construct($ID_VERSEMENT)
    {
        global $db;

        $ID_VERSEMENT = str_secur($ID_VERSEMENT);

        $req = $db->fetch('SELECT * FROM type_de_versement WHERE ID_VERSEMENT = ?', [$ID_VERSEMENT], false);
        $data = $req;

        $this->ID_VERSEMENT = $ID_VERSEMENT;
        $this->LIBELLE_TYPE_VERSEMENT = $data['LIBELLE_TYPE_VERSEMENT'];

        
    }

       static function AJOUT_VERSEMENT($LIBELLE_TYPE_VERSEMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO type_de_versement (LIBELLE_TYPE_VERSEMENT) VALUES (?)', [$LIBELLE_TYPE_VERSEMENT], false);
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

    // MODIFICATION D'UNE ASSOCIATION
    static function MODIFICATION_ASSOCIATION($CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE,$CODE_ASSOCIATION)
    {
        global $db;

        $CODE_ASSOCIATION = str_secur($CODE_ASSOCIATION);

        $curentAssociation = new Association($CODE_ASSOCIATION);

        if (($curentAssociation->CODE_ASSOCIATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `association` SET `CODE_LOCALITE` = ?,`NOM_ASSOCIATION` = ?, `SIGLE_ASSOCIATION` = ?, `DATE_CREATION` = ?, `NUM_RECEPISE` = ?, `NB_ADHERENT` = ?, `OBJECTIF` = ?, `FINANCEMENT` = ?, `ACTIVITE_PHARE` = ?,`RAISON_SOCIALE` = ? WHERE `association`.`CODE_ASSOCIATION` = ?',[$CODE_LOCALITE, $NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE,$CODE_ASSOCIATION], false);

            return $reqProduct;

        }else
        {
            echo 'Association inexsistante';
        }

    }
}
