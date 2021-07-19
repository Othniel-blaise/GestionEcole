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
    function __construct($CODE_FICHIER)
    {
        global $db;

        $CODE_FICHIER = str_secur($CODE_FICHIER);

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

        static function LISTE_FICHIER() {

        global $db;

        $req = $db->fetch('SELECT * FROM `DOCUMENT`', [], true);
        return $req;

    }

    static function LISTE_FICHIER_INFO() {

        global $db;

        $req = $db->fetch('SELECT * FROM DOCUMENT,ASSOCIATION,TYPE_DOCUMENT WHERE association.CODE_ASSOCIATION=DOCUMENT.CODE_ASSOCIATION AND DOCUMENT.CODE_TYPE_DOCUMENT=TYPE_DOCUMENT.CODE_TYPE_DOCUMENT', [], true);
        return $req;

    }

    static function SUPPRIMER_FICHIER($CODE_FICHIER)
    {
        global $db;

        $CODE_FICHIER = str_secur($CODE_FICHIER);

        $req = $db->fetch('
            DELETE 
            FROM FICHIER  
            WHERE CODE_FICHIER= ?
            ',
            [$CODE_FICHIER], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_FICHIER($LIBELLE_FICHIER, $CODE_FICHIER)
    {
        global $db;

        $CODE_FICHIER = str_secur($CODE_FICHIER);
        $LIBELLE_FICHIER = str_secur($LIBELLE_FICHIER);
        $curentFICHIER = new FICHIER($CODE_FICHIER);

        if (($curentFICHIER->CODE_FICHIER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `FICHIER` SET `CODE_FICHIER` = ?, `LIBELLE_FICHIER` = ? WHERE `FICHIER`.`CODE_FICHIER` = ?',[$LIBELLE_FICHIER,], false);

            return $reqProduct;

        }else
        {
            echo 'FICHIER INEXISTANT';
        }

    }
}