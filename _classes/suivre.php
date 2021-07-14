<?php

/**
 * 
 */
class Suivre
{
    public $CODE_FORMATION;
    PUBLIC $CODE_ASSOCIATION;
    
    function __construct($CODE_ASSOCIATION,$CODE_FORMATION)
    {
        global $db;

        $CODE_FORMATION = str_secur($CODE_ASSOCIATION, $CODE_FORMATION);

        $req = $db->fetch('SELECT * FROM INTERVENIR WHERE CODE_FORMATION = ? AND CODE_ASSOCIATION = ?', [$CODE_ASSOCIATION, $CODE_FORMATION], false);
        $data = $req;

        $this->CODE_FORMATION = $CODE_FORMATION;
        $this->CODE_FORMATION = $data['CODE_FORMATION'];
        $this->CODE_ASSOCIATION = $CODE_ASSOCIATION;
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        
    }

       static function AJOUT_SUIVRE($CODE_ASSOCIATION, $CODE_FORMATION) {

        global $db;

        $req = $db->fetch('INSERT INTO SUIVRE (CODE_ASSOCIATION, CODE_FORMATION) VALUES (?,?)', [$CODE_ASSOCIATION, $CODE_FORMATION], false);
        return $req;

    }

        static function LISTE_SUIVRE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `SUIVRE`', [], true);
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