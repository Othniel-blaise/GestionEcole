<?php

/**
 * 
 */
class TypeAssistance
{
    public $CODE_TYPE_ASSISTANCE;
    PUBLIC $LIBELLE_TYPE_ASSISTANCE;
    
    function __construct($CODE_TYPE_ASSISTANCE)
    {
        global $db;

        $CODE_TYPE_ASSISTANCE = str_secur($CODE_TYPE_ASSISTANCE);

        $req = $db->fetch('SELECT * FROM TYPE_ASSISTANCE WHERE CODE_TYPE_ASSISTANCE = ?', [$CODE_TYPE_ASSISTANCE], false);
        $data = $req;

        $this->CODE_TYPE_ASSISTANCE = $CODE_TYPE_ASSISTANCE;
        $this->CODE_TYPE_ASSISTANCE = $data['CODE_TYPE_ASSISTANCE'];
        
    }

       static function AjoutTYPE_ASSISTANCE($LIBELLE_TYPE_ASSISTANCE) {

        global $db;

        $req = $db->fetch('INSERT INTO TYPE_ASSISTANCE (LIBELLE_TYPE_ASSISTANCE) VALUES (?)', [$LIBELLE_TYPE_ASSISTANCE], false);
        return $req;

    }

        static function LISTE_TYPE_ASSISTANCE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `TYPE_ASSISTANCE`', [], true);
        return $req;

    }

    static function SUPPRIMER_TYPE_ASSISTANCE($CODE_TYPE_ASSISTANCE)
    {
        global $db;

        $CODE_TYPE_ASSISTANCE = str_secur($CODE_TYPE_ASSISTANCE);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_ASSISTANCE  
            WHERE CODE_TYPE_ASSISTANCE= ?
            ',
            [$CODE_TYPE_ASSISTANCE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_ASSISTANCE($LIBELLE_TYPE_ASSISTANCE, $CODE_TYPE_ASSISTANCE)
    {
        global $db;

        $CODE_TYPE_ASSISTANCE = str_secur($CODE_TYPE_ASSISTANCE);
        $LIBELLE_TYPE_ASSISTANCE = str_secur($LIBELLE_TYPE_ASSISTANCE);
        $curentTYPE_ASSISTANCE = new TYPE_ASSISTANCE($CODE_TYPE_ASSISTANCE);

        if (($curentTYPE_ASSISTANCE->CODE_TYPE_ASSISTANCE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_ASSISTANCE` SET `CODE_TYPE_ASSISTANCE` = ?, `LIBELLE_TYPE_ASSISTANCE` = ? WHERE `TYPE_ASSISTANCE`.`CODE_TYPE_ASSISTANCE` = ?',[$LIBELLE_TYPE_ASSISTANCE,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_ASSISTANCE INEXISTANT';
        }

    }
}