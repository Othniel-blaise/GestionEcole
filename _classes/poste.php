<?php

/**
 * 
 */
class Poste
{
    public $CODE_POSTE;
    PUBLIC $LIBELLE_POSTE;
    
    function __construct($CODE_POSTE)
    {
        global $db;

        $CODE_POSTE = str_secur($CODE_POSTE);

        $req = $db->fetch('SELECT * FROM POSTE WHERE CODE_POSTE = ?', [$CODE_POSTE], false);
        $data = $req;

        $this->CODE_POSTE = $CODE_POSTE;
        $this->CODE_POSTE = $data['CODE_POSTE'];
        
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

    static function SUPPRIMER_POSTE($CODE_POSTE)
    {
        global $db;

        $CODE_POSTE = str_secur($CODE_POSTE);

        $req = $db->fetch('
            DELETE 
            FROM POSTE  
            WHERE CODE_POSTE= ?
            ',
            [$CODE_POSTE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_POSTE($LIBELLE_POSTE, $CODE_POSTE)
    {
        global $db;

        $CODE_POSTE = str_secur($CODE_POSTE);
        $LIBELLE_POSTE = str_secur($LIBELLE_POSTE);
        $curentPOSTE = new POSTE($CODE_POSTE);

        if (($curentPOSTE->CODE_POSTE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `POSTE` SET `CODE_POSTE` = ?, `LIBELLE_POSTE` = ? WHERE `POSTE`.`CODE_POSTE` = ?',[$LIBELLE_POSTE,], false);

            return $reqProduct;

        }else
        {
            echo 'POSTE INEXISTANT';
        }

    }
}