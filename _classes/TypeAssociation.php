<?php

/**
 * 
 */
class TypeAssociation
{
    public $ID_TYPE_ASSOCIATION;
    PUBLIC $LIBELLE_TYPE_ASSOCIATION;
    
    function __construct($ID_TYPE_ASSOCIATION)
    {
        global $db;

        $ID_TYPE_ASSOCIATION = str_secur($ID_TYPE_ASSOCIATION);

        $req = $db->fetch('SELECT * FROM TYPE_ASSOCIATION WHERE ID_TYPE_ASSOCIATION = ?', [$ID_TYPE_ASSOCIATION], false);
        $data = $req;

        $this->ID_TYPE_ASSOCIATION = $ID_TYPE_ASSOCIATION;
        $this->ID_TYPE_ASSOCIATION = $data['ID_TYPE_ASSOCIATION'];
        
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

    static function SUPPRIMER_TYPE_ASSOCIATION($ID_TYPE_ASSOCIATION)
    {
        global $db;

        $ID_TYPE_ASSOCIATION = str_secur($ID_TYPE_ASSOCIATION);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_ASSOCIATION  
            WHERE ID_TYPE_ASSOCIATION= ?
            ',
            [$ID_TYPE_ASSOCIATION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_ASSOCIATION($LIBELLE_TYPE_ASSOCIATION, $ID_TYPE_ASSOCIATION)
    {
        global $db;

        $ID_TYPE_ASSOCIATION = str_secur($ID_TYPE_ASSOCIATION);
        $LIBELLE_TYPE_ASSOCIATION = str_secur($LIBELLE_TYPE_ASSOCIATION);
        $curentTYPE_ASSOCIATION = new TYPE_ASSOCIATION($ID_TYPE_ASSOCIATION);

        if (($curentTYPE_ASSOCIATION->ID_TYPE_ASSOCIATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_ASSOCIATION` SET `ID_TYPE_ASSOCIATION` = ?, `LIBELLE_TYPE_ASSOCIATION` = ? WHERE `TYPE_ASSOCIATION`.`ID_TYPE_ASSOCIATION` = ?',[$LIBELLE_TYPE_ASSOCIATION,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_ASSOCIATION INEXISTANT';
        }

    }
}