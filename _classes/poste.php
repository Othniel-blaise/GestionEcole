<?php

/**
 * 
 */
class Poste
{
    public $ID_POSTE;
    PUBLIC $LIBELLE_POSTE;
    
    function __construct($ID_POSTE)
    {
        global $db;

        $ID_POSTE = str_secur($ID_POSTE);

        $req = $db->fetch('SELECT * FROM POSTE WHERE ID_POSTE = ?', [$ID_POSTE], false);
        $data = $req;

        $this->ID_POSTE = $ID_POSTE;
        $this->ID_POSTE = $data['ID_POSTE'];
        
    }

       static function AjoutPOSTE($LIBELLE_POSTE) {

        global $db;

        $req = $db->fetch('INSERT INTO POSTE (LIBELLE_POSTE) VALUES (?)', [$LIBELLE_POSTE], false);
        return $req;

    }

        static function LISTE_POSTE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `POSTE`', [], true);
        return $req;

    }

    static function SUPPRIMER_POSTE($ID_POSTE)
    {
        global $db;

        $ID_POSTE = str_secur($ID_POSTE);

        $req = $db->fetch('
            DELETE 
            FROM POSTE  
            WHERE ID_POSTE= ?
            ',
            [$ID_POSTE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_POSTE($LIBELLE_POSTE, $ID_POSTE)
    {
        global $db;

        $ID_POSTE = str_secur($ID_POSTE);
        $LIBELLE_POSTE = str_secur($LIBELLE_POSTE);
        $curentPOSTE = new POSTE($ID_POSTE);

        if (($curentPOSTE->ID_POSTE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `POSTE` SET `ID_POSTE` = ?, `LIBELLE_POSTE` = ? WHERE `POSTE`.`ID_POSTE` = ?',[$LIBELLE_POSTE,], false);

            return $reqProduct;

        }else
        {
            echo 'POSTE INEXISTANT';
        }

    }
}