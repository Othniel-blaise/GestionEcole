<?php

/**
 * 
 */
class Direction
{
    public $ID_DIRECTION;
    PUBLIC $LIBELLE_DIRECTION;
    
    function __construct($ID_DIRECTION)
    {
        global $db;

        $ID_DIRECTION = str_secur($ID_DIRECTION);

        $req = $db->fetch('SELECT * FROM DIRECTION WHERE ID_DIRECTION = ?', [$ID_DIRECTION], false);
        $data = $req;

        $this->ID_DIRECTION = $ID_DIRECTION;
        $this->ID_DIRECTION = $data['ID_DIRECTION'];
        
    }

       static function AjoutDirection($LIBELLE_DIRECTION) {

        global $db;

        $req = $db->fetch('INSERT INTO DIRECTION (LIBELLE_DIRECTION) VALUES (?)', [$LIBELLE_DIRECTION], false);
        return $req;

    }

        static function LISTE_DIRECTION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `DIRECTION`', [], true);
        return $req;

    }

    static function SUPPRIMER_DIRECTION($ID_DIRECTION)
    {
        global $db;

        $ID_DIRECTION = str_secur($ID_DIRECTION);

        $req = $db->fetch('
            DELETE 
            FROM DIRECTION  
            WHERE ID_DIRECTION= ?
            ',
            [$ID_DIRECTION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_DIRECTION($ID_DIRECTION, $LIBELLE_DIRECTION)
    {
        global $db;

        $ID_DIRECTION = str_secur($ID_DIRECTION);
        $LIBELLE_DIRECTION = str_secur($LIBELLE_DIRECTION);
        $curentROLE = new ROLE($ID_DIRECTION);

        if (($curentROLE->ID_DIRECTION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `DIRECTION` SET `ID_DIRECTION` = ?, `LIBELLE_DIRECTION` = ? WHERE `DIRECTION`.`LIBELLE_DIRECTION` = ?',[$ID_DIRECTION, $LIBELLE_DIRECTION], false);

            return $reqProduct;

        }else
        {
            echo 'Direction1 INEXISTANT';
        }

    }
}