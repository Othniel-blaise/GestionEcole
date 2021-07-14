<?php

/**
 * 
 */
class TypeFormation
{
    public $CODE_TYPE_FORMATION;
    PUBLIC $LIBELLE_TYPE_FORMATION;
    
    function __construct($CODE_TYPE_FORMATION)
    {
        global $db;

        $CODE_TYPE_FORMATION = str_secur($CODE_TYPE_FORMATION);

        $req = $db->fetch('SELECT * FROM TYPE_FORMATION WHERE CODE_TYPE_FORMATION = ?', [$CODE_TYPE_FORMATION], false);
        $data = $req;

        $this->CODE_TYPE_FORMATION = $CODE_TYPE_FORMATION;
        $this->CODE_TYPE_FORMATION = $data['CODE_TYPE_FORMATION'];
        
    }

       static function AjoutTYPE_FORMATION($LIBELLE_TYPE_FORMATION) {

        global $db;

        $req = $db->fetch('INSERT INTO TYPE_FORMATION (LIBELLE_TYPE_FORMATION) VALUES (?)', [$LIBELLE_TYPE_FORMATION], false);
        return $req;

    }

        static function LISTE_TYPE_FORMATION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `TYPE_FORMATION`', [], true);
        return $req;

    }

    static function SUPPRIMER_TYPE_FORMATION($CODE_TYPE_FORMATION)
    {
        global $db;

        $CODE_TYPE_FORMATION = str_secur($CODE_TYPE_FORMATION);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_FORMATION  
            WHERE CODE_TYPE_FORMATION= ?
            ',
            [$CODE_TYPE_FORMATION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_FORMATION($LIBELLE_TYPE_FORMATION, $CODE_TYPE_FORMATION)
    {
        global $db;

        $CODE_TYPE_FORMATION = str_secur($CODE_TYPE_FORMATION);
        $LIBELLE_TYPE_FORMATION = str_secur($LIBELLE_TYPE_FORMATION);
        $curentTYPE_FORMATION = new TYPE_FORMATION($CODE_TYPE_FORMATION);

        if (($curentTYPE_FORMATION->CODE_TYPE_FORMATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_FORMATION` SET `CODE_TYPE_FORMATION` = ?, `LIBELLE_TYPE_FORMATION` = ? WHERE `TYPE_FORMATION`.`CODE_TYPE_FORMATION` = ?',[$LIBELLE_TYPE_FORMATION,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_FORMATION INEXISTANT';
        }

    }
}