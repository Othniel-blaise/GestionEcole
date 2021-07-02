<?php

/**
 * 
 */
class Localite
{
    public $ID_LOCALITE;
    PUBLIC $LIBELLE_LOCALITE;
    
    function __construct($ID_LOCALITE)
    {
        global $db;

        $ID_LOCALITE = str_secur($ID_LOCALITE);

        $req = $db->fetch('SELECT * FROM LOCALITE WHERE ID_LOCALITE = ?', [$ID_LOCALITE], false);
        $data = $req;

        $this->ID_LOCALITE = $ID_LOCALITE;
        $this->ID_LOCALITE = $data['ID_LOCALITE'];
        
    }

       static function AJOUT_LOCALITE($LIBELLE_LOCALITE) {

        global $db;

        $req = $db->fetch('INSERT INTO LOCALITE (LIBELLE_LOCALITE) VALUES (?)', [$LIBELLE_LOCALITE], false);
        return $req;

    }

        static function LISTE_LOCALITE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `LOCALITE`', [], true);
        return $req;

    }

    static function SUPPRIMER_LOCALITE($ID_LOCALITE)
    {
        global $db;

        $ID_LOCALITE = str_secur($ID_LOCALITE);

        $req = $db->fetch('
            DELETE 
            FROM LOCALITE  
            WHERE ID_LOCALITE= ?
            ',
            [$ID_LOCALITE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_LOCALITE($LIBELLE_LOCALITE, $ID_LOCALITE)
    {
        global $db;

        $ID_LOCALITE = str_secur($ID_LOCALITE);
        $LIBELLE_LOCALITE = str_secur($LIBELLE_LOCALITE);
        $curentLOCALITE = new LOCALITE($ID_LOCALITE);

        if (($curentLOCALITE->ID_LOCALITE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `LOCALITE` SET `ID_LOCALITE` = ?, `LIBELLE_LOCALITE` = ? WHERE `LOCALITE`.`ID_LOCALITE` = ?',[$LIBELLE_LOCALITE,], false);

            return $reqProduct;

        }else
        {
            echo 'LOCALITE INEXISTANT';
        }

    }
}