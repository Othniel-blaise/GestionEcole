<?php

/**
 * 
 */
class Document
{
    public $CODE_FICHIER;
    PUBLIC $CODE_TYPE_DOCUMENT;
    public $CODE_ASSOCIATION;
    PUBLIC $NOM_FICHIER;    
    function __construct($CODE_DOMAINE)
    {
        global $db;

        $CODE_DOMAINE = str_secur($CODE_FICHIER);

        $req = $db->fetch('SELECT * FROM DOCUMENT WHERE CODE_FICHIER = ?', [$CODE_FICHIER], false);
        $data = $req;

        $this->CODE_FICHIER = $CODE_FICHIER;
        $this->CODE_FICHIER = $data['CODE_FICHIER'];
        
    }

       static function AJOUT_DOCUMENT($CODE_TYPE_DOCUMENT,$CODE_ASSOCIATION,$NOM_FICHIER) {

        global $db;

        $req = $db->fetch('INSERT INTO DOCUMENT (CODE_TYPE_DOCUMENT,CODE_ASSOCIATION,NOM_FICHIER) VALUES (?,?,?)', [$CODE_TYPE_DOCUMENT,$CODE_ASSOCIATION,$NOM_FICHIER], false);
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