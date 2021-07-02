<?php

/**
 * 
 */
class Role
{
    public $ID_ROLE;
    PUBLIC $LIBELLE_ROLE;
    
    function __construct($ID_ROLE)
    {
        global $db;

        $ID_ROLE = str_secur($ID_ROLE);

        $req = $db->fetch('SELECT * FROM ROLE WHERE ID_ROLE = ?', [$ID_ROLE], false);
        $data = $req;

        $this->ID_ROLE = $ID_ROLE;
        $this->ID_ROLE = $data['ID_ROLE'];
        
    }

       static function AjoutRole($LIBELLE_ROLE) {

        global $db;

        $req = $db->fetch('INSERT INTO ROLE (LIBELLE_ROLE) VALUES (?)', [$LIBELLE_ROLE], false);
        return $req;

    }

        static function LISTE_ROLE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `ROLE`', [], true);
        return $req;

    }

    static function SUPPRIMER_ROLE($ID_ROLE)
    {
        global $db;

        $ID_ROLE = str_secur($ID_ROLE);

        $req = $db->fetch('
            DELETE 
            FROM ROLE  
            WHERE ID_ROLE= ?
            ',
            [$ID_ROLE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_ROLE($LIBELLE_ROLE, $ID_ROLE)
    {
        global $db;

        $ID_ROLE = str_secur($ID_ROLE);
        $LIBELLE_ROLE = str_secur($LIBELLE_ROLE);
        $curentROLE = new ROLE($ID_ROLE);

        if (($curentROLE->ID_ROLE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `ROLE` SET `ID_ROLE` = ?, `LIBELLE_ROLE` = ? WHERE `ROLE`.`ID_ROLE` = ?',[$LIBELLE_ROLE,], false);

            return $reqProduct;

        }else
        {
            echo 'ROLE INEXISTANT';
        }

    }
}