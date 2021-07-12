<?php

/**
 * 
 */
class Intervenir
{
    public $CODE_DOMAINE;
    PUBLIC $CODE_ASSOCIATION;
    
    function __construct($CODE_ASSOCIATION,$CODE_DOMAINE)
    {
        global $db;

        $CODE_DOMAINE = str_secur($CODE_ASSOCIATION, $CODE_DOMAINE);

        $req = $db->fetch('SELECT * FROM INTERVENIR WHERE CODE_DOMAINE = ? AND CODE_ASSOCIATION = ?', [$CODE_ASSOCIATION, $CODE_DOMAINE], false);
        $data = $req;

        $this->CODE_DOMAINE = $CODE_DOMAINE;
        $this->CODE_DOMAINE = $data['CODE_DOMAINE'];
        $this->CODE_ASSOCIATION = $CODE_ASSOCIATION;
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        
    }

       static function AJOUT_INTERVENIR($CODE_ASSOCIATION, $CODE_DOMAINE) {

        global $db;

        $req = $db->fetch('INSERT INTO INTERVENIR (CODE_ASSOCIATION, CODE_DOMAINE) VALUES (?,?)', [$CODE_ASSOCIATION, $CODE_DOMAINE], false);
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