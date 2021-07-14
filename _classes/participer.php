<?php

/**
 * 
 */
class Participer
{
    public $CODE_EVENEMENT;
    PUBLIC $CODE_ASSOCIATION;
    
    function __construct($CODE_ASSOCIATION,$CODE_EVENEMENT)
    {
        global $db;

        $CODE_EVENEMENT = str_secur($CODE_ASSOCIATION, $CODE_EVENEMENT);

        $req = $db->fetch('SELECT * FROM INTERVENIR WHERE CODE_EVENEMENT = ? AND CODE_ASSOCIATION = ?', [$CODE_ASSOCIATION, $CODE_EVENEMENT], false);
        $data = $req;

        $this->CODE_EVENEMENT = $CODE_EVENEMENT;
        $this->CODE_EVENEMENT = $data['CODE_EVENEMENT'];
        $this->CODE_ASSOCIATION = $CODE_ASSOCIATION;
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        
    }

       static function AJOUT_PARTICIPER($CODE_ASSOCIATION, $CODE_EVENEMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO PARTICIPER (CODE_ASSOCIATION, CODE_EVENEMENT) VALUES (?,?)', [$CODE_ASSOCIATION, $CODE_EVENEMENT], false);
        return $req;

    }

        static function LISTE_PARTICIPER() {

        global $db;

        $req = $db->fetch('SELECT * FROM `PARTICIPER`', [], true);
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