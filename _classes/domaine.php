<?php

/**
 * 
 */
class Domaine
{
    public $CODE_DOMAINE;
    PUBLIC $LIBELLE_DOMAINE;
    
    function __construct($CODE_DOMAINE)
    {
        global $db;

        $CODE_DOMAINE = str_secur($CODE_DOMAINE);

        $req = $db->fetch('SELECT * FROM DOMAINE WHERE CODE_DOMAINE = ?', [$CODE_DOMAINE], false);
        $data = $req;

        $this->CODE_DOMAINE = $CODE_DOMAINE;
        $this->CODE_DOMAINE = $data['CODE_DOMAINE'];
        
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

    static function SUPPRIMER_DOMAINE($CODE_DOMAINE)
    {
        global $db;

        $CODE_DOMAINE = str_secur($CODE_DOMAINE);

        $req = $db->fetch('
            DELETE 
            FROM DOMAINE  
            WHERE CODE_DOMAINE= ?
            ',
            [$CODE_DOMAINE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_DOMAINE($LIBELLE_DOMAINE, $CODE_DOMAINE)
    {
        global $db;

        $CODE_DOMAINE = str_secur($CODE_DOMAINE);
        $LIBELLE_DOMAINE = str_secur($LIBELLE_DOMAINE);
        $curentDOMAINE = new DOMAINE($CODE_DOMAINE);

        if (($curentDOMAINE->CODE_DOMAINE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `DOMAINE` SET `CODE_DOMAINE` = ?, `LIBELLE_DOMAINE` = ? WHERE `DOMAINE`.`CODE_DOMAINE` = ?',[$LIBELLE_DOMAINE,], false);

            return $reqProduct;

        }else
        {
            echo 'DOMAINE INEXISTANT';
        }

    }
}