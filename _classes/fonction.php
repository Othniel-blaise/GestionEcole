<?php

/**
 * 
 */
class Fonction
{
    public $ID_DIRECTION;
    PUBLIC $LIBELLE_DIRECTION;
    
    function __construct($ID_FONCTION)
    {
        global $db;

        $ID_DIRECTION = str_secur($ID_FONCTION);

        $req = $db->fetch('SELECT * FROM Fonction WHERE ID_FONCTION = ?', [$ID_FONCTION], false);
        $data = $req;

        $this->ID_FONCTION = $ID_FONCTION;
        $this->ID_FONCTION = $data['ID_FONCTION'];
        
    }

       static function AjoutFonction($LIBELLE_FONCTION) {

        global $db;

        $req = $db->fetch('INSERT INTO FONCTION (LIBELLE_FONCTION) VALUES (?)', [$LIBELLE_FONCTION], false);
        return $req;

    }

        static function LISTE_FONCTION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `FONCTION`', [], true);
        return $req;

    }

    static function SUPPRIMER_FONCTION($ID_FONCTION)
    {
        global $db;

        $ID_FONCTION = str_secur($ID_FONCTION);

        $req = $db->fetch('
            DELETE 
            FROM FONCTION  
            WHERE ID_FONCTION= ?
            ',
            [$ID_FONCTION], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_FONCTION($ID_FONCTION, $LIBELLE_FONCTION)
    {
        global $db;

        $ID_FONCTION = str_secur($ID_FONCTION);
        $LIBELLE_FONCTION = str_secur($LIBELLE_FONCTION);
        $curentROLE = new ROLE($ID_FONCTION);

        if (($curentROLE->ID_FONCTION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `FONCTION` SET `ID_FONCTION` = ?, `LIBELLE_FONCTION` = ? WHERE `FONCTION`.`LIBELLE_FONCTION` = ?',[$ID_FONCTION, $LIBELLE_FONCTION], false);

            return $reqProduct;

        }else
        {
            echo 'Direction1 INEXISTANT';
        }

    }
}