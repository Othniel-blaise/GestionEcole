<?php

/**
 * 
 */
class TypeEvenement
{
    public $CODE_TYPE_EVENEMENT;
    PUBLIC $LIBELLE_TYPE_EVENEMENT;
    
    function __construct($CODE_TYPE_EVENEMENT)
    {
        global $db;

        $CODE_TYPE_EVENEMENT = str_secur($CODE_TYPE_EVENEMENT);

        $req = $db->fetch('SELECT * FROM TYPE_EVENEMENT WHERE CODE_TYPE_EVENEMENT = ?', [$CODE_TYPE_EVENEMENT], false);
        $data = $req;

        $this->CODE_TYPE_EVENEMENT = $CODE_TYPE_EVENEMENT;
        $this->CODE_TYPE_EVENEMENT = $data['CODE_TYPE_EVENEMENT'];
        
    }

       static function AjoutTYPE_EVENEMENT($LIBELLE_TYPE_EVENEMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO TYPE_EVENEMENT (LIBELLE_TYPE_EVENEMENT) VALUES (?)', [$LIBELLE_TYPE_EVENEMENT], false);
        return $req;

    }

        static function LISTE_TYPE_EVENEMENT() {

        global $db;

        $req = $db->fetch('SELECT * FROM `TYPE_EVENEMENT`', [], true);
        return $req;

    }

    static function SUPPRIMER_TYPE_EVENEMENT($CODE_TYPE_EVENEMENT)
    {
        global $db;

        $CODE_TYPE_EVENEMENT = str_secur($CODE_TYPE_EVENEMENT);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_EVENEMENT  
            WHERE CODE_TYPE_EVENEMENT= ?
            ',
            [$CODE_TYPE_EVENEMENT], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_EVENEMENT($LIBELLE_TYPE_EVENEMENT, $CODE_TYPE_EVENEMENT)
    {
        global $db;

        $CODE_TYPE_EVENEMENT = str_secur($CODE_TYPE_EVENEMENT);
        $LIBELLE_TYPE_EVENEMENT = str_secur($LIBELLE_TYPE_EVENEMENT);
        $curentTYPE_EVENEMENT = new TYPE_EVENEMENT($CODE_TYPE_EVENEMENT);

        if (($curentTYPE_EVENEMENT->CODE_TYPE_EVENEMENT != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_EVENEMENT` SET `CODE_TYPE_EVENEMENT` = ?, `LIBELLE_TYPE_EVENEMENT` = ? WHERE `TYPE_EVENEMENT`.`CODE_TYPE_EVENEMENT` = ?',[$LIBELLE_TYPE_EVENEMENT,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_EVENEMENT INEXISTANT';
        }

    }
}