<?php

/**
 * 
 */
class TypeAssociation
{
    public $CODE_TYPE_ASSOCIATION;
    PUBLIC $LIBELLE_TYPE_ASSOCIATION;
    
    function __construct($CODE_TYPE_ASSOCIATION)
    {
        global $db;

        $CODE_TYPE_ASSOCIATION = str_secur($CODE_TYPE_ASSOCIATION);

        $req = $db->fetch('SELECT * FROM TYPE_ASSOCIATION WHERE CODE_TYPE_ASSOCIATION = ?', [$CODE_TYPE_ASSOCIATION], false);
        $data = $req;

        $this->CODE_TYPE_ASSOCIATION = $CODE_TYPE_ASSOCIATION;
        $this->CODE_TYPE_ASSOCIATION = $data['CODE_TYPE_ASSOCIATION'];
        
    }

       static function AjoutTYPE_ASSOCIATION($LIBELLE_TYPE_ASSOCIATION) {

        global $db;

        $req = $db->fetch('INSERT INTO TYPE_ASSOCIATION (LIBELLE_TYPE_ASSOCIATION) VALUES (?)', [$LIBELLE_TYPE_ASSOCIATION], false);
        return $req;

    }

        static function LISTE_TYPE_ASSOCIATION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `TYPE_ASSOCIATION`', [], true);
        return $req;

    }

    static function SUPPRIMER_TYPE_ASSOCIATION($CODE_TYPE_ASSOCIATION)
    {
        global $db;

        $CODE_TYPE_ASSOCIATION = str_secur($CODE_TYPE_ASSOCIATION);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_ASSOCIATION  
            WHERE CODE_TYPE_ASSOCIATION= ?
            ',
            [$CODE_TYPE_ASSOCIATION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_ASSOCIATION($LIBELLE_TYPE_ASSOCIATION, $CODE_TYPE_ASSOCIATION)
    {
        global $db;

        $CODE_TYPE_ASSOCIATION = str_secur($CODE_TYPE_ASSOCIATION);
        $LIBELLE_TYPE_ASSOCIATION = str_secur($LIBELLE_TYPE_ASSOCIATION);
        $curentTYPE_ASSOCIATION = new TYPE_ASSOCIATION($CODE_TYPE_ASSOCIATION);

        if (($curentTYPE_ASSOCIATION->CODE_TYPE_ASSOCIATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_ASSOCIATION` SET `CODE_TYPE_ASSOCIATION` = ?, `LIBELLE_TYPE_ASSOCIATION` = ? WHERE `TYPE_ASSOCIATION`.`CODE_TYPE_ASSOCIATION` = ?',[$LIBELLE_TYPE_ASSOCIATION,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_ASSOCIATION INEXISTANT';
        }

    }
}