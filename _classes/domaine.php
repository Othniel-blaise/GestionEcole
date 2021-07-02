<?php

/**
 * 
 */
class Domaine
{
    public $ID_DOMAINE;
    PUBLIC $LIBELLE_DOMAINE;
    
    function __construct($ID_DOMAINE)
    {
        global $db;

        $ID_DOMAINE = str_secur($ID_DOMAINE);

        $req = $db->fetch('SELECT * FROM DOMAINE WHERE ID_DOMAINE = ?', [$ID_DOMAINE], false);
        $data = $req;

        $this->ID_DOMAINE = $ID_DOMAINE;
        $this->ID_DOMAINE = $data['ID_DOMAINE'];
        
    }

       static function AjoutDomaine($LIBELLE_DOMAINE) {

        global $db;

        $req = $db->fetch('INSERT INTO DOMAINE (LIBELLE_DOMAINE) VALUES (?)', [$LIBELLE_DOMAINE], false);
        return $req;

    }

        static function LISTE_DOMAINE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `DOMAINE`', [], true);
        return $req;

    }

    static function SUPPRIMER_DOMAINE($ID_DOMAINE)
    {
        global $db;

        $ID_DOMAINE = str_secur($ID_DOMAINE);

        $req = $db->fetch('
            DELETE 
            FROM DOMAINE  
            WHERE ID_DOMAINE= ?
            ',
            [$ID_DOMAINE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_DOMAINE($LIBELLE_DOMAINE, $ID_DOMAINE)
    {
        global $db;

        $ID_DOMAINE = str_secur($ID_DOMAINE);
        $LIBELLE_DOMAINE = str_secur($LIBELLE_DOMAINE);
        $curentDOMAINE = new DOMAINE($ID_DOMAINE);

        if (($curentDOMAINE->ID_DOMAINE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `DOMAINE` SET `ID_DOMAINE` = ?, `LIBELLE_DOMAINE` = ? WHERE `DOMAINE`.`ID_DOMAINE` = ?',[$LIBELLE_DOMAINE,], false);

            return $reqProduct;

        }else
        {
            echo 'DOMAINE INEXISTANT';
        }

    }
}